<?php

namespace App\Services\Availability;

use App\Models\Booking;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Decides whether a proposed time window collides with existing bookings.
 *
 * All times are handled in UTC. A booking "occupies" its service window padded
 * by that service's buffer_before / buffer_after, so back-to-back appointments
 * still respect clean-up / prep time.
 */
class ConflictChecker
{
    /**
     * @param  Collection<int,Booking>|null  $existing  Pre-loaded bookings to test against
     *                                                   (avoids N queries when scanning a day).
     */
    public function hasConflict(
        int $businessId,
        ?int $staffId,
        ?int $resourceId,
        CarbonInterface $start,
        CarbonInterface $end,
        int $bufferBefore = 0,
        int $bufferAfter = 0,
        ?int $ignoreBookingId = null,
        ?Collection $existing = null,
    ): bool {
        $candStart = $start->copy()->subMinutes($bufferBefore);
        $candEnd = $end->copy()->addMinutes($bufferAfter);

        $bookings = $existing ?? $this->loadBookingsForWindow(
            $businessId, $staffId, $resourceId, $candStart, $candEnd, $ignoreBookingId
        );

        foreach ($bookings as $booking) {
            if ($ignoreBookingId && $booking->id === $ignoreBookingId) {
                continue;
            }

            // Only same-staff (or same-resource) bookings can collide.
            $sameStaff = $staffId && $booking->staff_id === $staffId;
            $sameResource = $resourceId && $booking->resource_id === $resourceId;

            if (! $sameStaff && ! $sameResource) {
                continue;
            }

            $bBefore = $booking->service?->buffer_before ?? 0;
            $bAfter = $booking->service?->buffer_after ?? 0;

            $bStart = $booking->starts_at->copy()->subMinutes($bBefore);
            $bEnd = $booking->ends_at->copy()->addMinutes($bAfter);

            // Half-open overlap test: [candStart, candEnd) vs [bStart, bEnd)
            if ($candStart->lt($bEnd) && $bStart->lt($candEnd)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return Collection<int,Booking>
     */
    public function loadBookingsForWindow(
        int $businessId,
        ?int $staffId,
        ?int $resourceId,
        CarbonInterface $start,
        CarbonInterface $end,
        ?int $ignoreBookingId = null,
    ): Collection {
        return Booking::query()
            ->with('service:id,buffer_before,buffer_after')
            ->where('business_id', $businessId)
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->where(function ($q) use ($staffId, $resourceId) {
                $q->when($staffId, fn ($qq) => $qq->orWhere('staff_id', $staffId));
                $q->when($resourceId, fn ($qq) => $qq->orWhere('resource_id', $resourceId));
                // Fallback so an empty where() never selects everything:
                if (! $staffId && ! $resourceId) {
                    $qq = $q->whereRaw('1 = 0');
                }
            })
            // widen window by a day on each side so padded buffers are covered
            ->where('starts_at', '<', $end->copy()->addDay())
            ->where('ends_at', '>', $start->copy()->subDay())
            ->get();
    }
}
