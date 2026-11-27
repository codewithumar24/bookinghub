<?php

namespace App\Services\Availability;

use App\Models\Business;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Produces the list of bookable start times for a given business + service on a
 * given local date, optionally constrained to one staff member.
 *
 * Pipeline:
 *   business working hours (for weekday)
 *     ∩ staff working hours (if a staff member is chosen)
 *     − availability overrides (holiday / block)
 *     + "extra" overrides
 *     − existing bookings (with buffers)  → via ConflictChecker
 *
 * Times are generated in the business timezone, then returned with UTC start/end
 * so the caller can persist directly.
 */
class SlotGenerator
{
    public function __construct(private ConflictChecker $conflicts) {}

    /**
     * @return Collection<int,array{start_local:string,end_local:string,start_utc:CarbonInterface,end_utc:CarbonInterface,staff_id:?int}>
     */
    public function forDate(Business $business, Service $service, string $date, ?User $staff = null): Collection
    {
        $tz = $business->timezone ?: 'UTC';
        $day = Carbon::createFromFormat('Y-m-d', $date, $tz)->startOfDay();
        $weekday = (int) $day->dayOfWeek; // 0 = Sunday

        // Which staff members are we scanning? A specific one, or all who can do this service.
        $staffMembers = $staff
            ? collect([$staff])
            : $service->staff()->get();

        // If the service has no explicitly assigned staff, treat the business itself as the resource.
        $scanTargets = $staffMembers->isNotEmpty()
            ? $staffMembers->map(fn (User $u) => ['staff' => $u])->all()
            : [['staff' => null]];

        $granularity = (int) ($business->settings['slot_granularity'] ?? 15); // minutes
        $granularity = max(5, $granularity);

        $now = Carbon::now($tz);
        $leadMinutes = (int) ($business->settings['min_lead_minutes'] ?? 60);
        $earliestBookable = $now->copy()->addMinutes($leadMinutes);

        $slots = collect();
        $seen = [];

        foreach ($scanTargets as $target) {
            /** @var User|null $member */
            $member = $target['staff'];

            $windows = $this->workingWindows($business, $member, $day, $weekday, $tz);

            foreach ($windows as [$winStart, $winEnd]) {
                $cursor = $winStart->copy();

                while ($cursor->copy()->addMinutes($service->duration_min)->lte($winEnd)) {
                    $slotStart = $cursor->copy();
                    $slotEnd = $cursor->copy()->addMinutes($service->duration_min);

                    $cursor->addMinutes($granularity);

                    // Skip past / too-soon slots.
                    if ($slotStart->lt($earliestBookable)) {
                        continue;
                    }

                    $startUtc = $slotStart->copy()->utc();
                    $endUtc = $slotEnd->copy()->utc();

                    $conflict = $this->conflicts->hasConflict(
                        businessId: $business->id,
                        staffId: $member?->id,
                        resourceId: null,
                        start: $startUtc,
                        end: $endUtc,
                        bufferBefore: $service->buffer_before,
                        bufferAfter: $service->buffer_after,
                    );

                    if ($conflict) {
                        continue;
                    }

                    // De-duplicate identical times when scanning "any staff".
                    $key = $slotStart->format('H:i');
                    if (isset($seen[$key]) && $staff === null) {
                        continue;
                    }
                    $seen[$key] = true;

                    $slots->push([
                        'start_local' => $slotStart->format('H:i'),
                        'end_local' => $slotEnd->format('H:i'),
                        'start_utc' => $startUtc,
                        'end_utc' => $endUtc,
                        'staff_id' => $member?->id,
                    ]);
                }
            }
        }

        return $slots->sortBy('start_local')->values();
    }

    /**
     * Compute the working window(s) for the owner (business ∩ staff) on a date,
     * after applying overrides. Returns an array of [Carbon $start, Carbon $end].
     *
     * @return array<int,array{0:CarbonInterface,1:CarbonInterface}>
     */
    protected function workingWindows(Business $business, ?User $staff, CarbonInterface $day, int $weekday, string $tz): array
    {
        // 1. Business hours for this weekday.
        $bizHour = $business->workingHours()
            ->where('day_of_week', $weekday)
            ->first();

        if (! $bizHour || $bizHour->is_closed || ! $bizHour->start_time) {
            return [];
        }

        $start = $this->at($day, $bizHour->start_time, $tz);
        $end = $this->at($day, $bizHour->end_time, $tz);

        // 2. Intersect with staff hours, if a staff member is specified.
        if ($staff) {
            $staffHour = $staff->morphMany(\App\Models\WorkingHour::class, 'owner')
                ->where('day_of_week', $weekday)
                ->first();

            if ($staffHour && ! $staffHour->is_closed && $staffHour->start_time) {
                $sStart = $this->at($day, $staffHour->start_time, $tz);
                $sEnd = $this->at($day, $staffHour->end_time, $tz);
                $start = $start->greaterThan($sStart) ? $start : $sStart;
                $end = $end->lessThan($sEnd) ? $end : $sEnd;
            } elseif ($staffHour && $staffHour->is_closed) {
                return []; // staff off that day
            }
            // If staff has no row for the weekday, fall back to business hours.
        }

        if ($start->gte($end)) {
            return [];
        }

        $windows = [[$start, $end]];

        // 3. Apply overrides (holiday closes the day; block removes a slice).
        $windows = $this->applyOverrides($business, $staff, $day, $tz, $windows);

        return $windows;
    }

    /**
     * @param  array<int,array{0:CarbonInterface,1:CarbonInterface}>  $windows
     * @return array<int,array{0:CarbonInterface,1:CarbonInterface}>
     */
    protected function applyOverrides(Business $business, ?User $staff, CarbonInterface $day, string $tz, array $windows): array
    {
        $owners = [$business];
        if ($staff) {
            $owners[] = $staff;
        }

        foreach ($owners as $owner) {
            $overrides = $owner->morphMany(\App\Models\AvailabilityOverride::class, 'owner')
                ->whereDate('date', $day->toDateString())
                ->get();

            foreach ($overrides as $ov) {
                if ($ov->type === 'holiday') {
                    return [];
                }

                if ($ov->type === 'block' && $ov->start_time && $ov->end_time) {
                    $bStart = $this->at($day, $ov->start_time, $tz);
                    $bEnd = $this->at($day, $ov->end_time, $tz);
                    $windows = $this->subtract($windows, $bStart, $bEnd);
                }

                if ($ov->type === 'extra' && $ov->start_time && $ov->end_time) {
                    $windows[] = [$this->at($day, $ov->start_time, $tz), $this->at($day, $ov->end_time, $tz)];
                }
            }
        }

        return $windows;
    }

    /**
     * Remove [cutStart, cutEnd) from a set of windows.
     *
     * @param  array<int,array{0:CarbonInterface,1:CarbonInterface}>  $windows
     * @return array<int,array{0:CarbonInterface,1:CarbonInterface}>
     */
    protected function subtract(array $windows, CarbonInterface $cutStart, CarbonInterface $cutEnd): array
    {
        $result = [];

        foreach ($windows as [$s, $e]) {
            if ($cutEnd->lte($s) || $cutStart->gte($e)) {
                $result[] = [$s, $e]; // no overlap
                continue;
            }
            if ($cutStart->gt($s)) {
                $result[] = [$s, $cutStart->copy()];
            }
            if ($cutEnd->lt($e)) {
                $result[] = [$cutEnd->copy(), $e];
            }
        }

        return $result;
    }

    protected function at(CarbonInterface $day, string $time, string $tz): CarbonInterface
    {
        [$h, $m] = array_pad(explode(':', $time), 2, '00');

        return $day->copy()->setTimezone($tz)->setTime((int) $h, (int) $m, 0);
    }
}
