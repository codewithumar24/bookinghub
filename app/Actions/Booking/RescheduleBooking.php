<?php

namespace App\Actions\Booking;

use App\Models\Booking;
use App\Services\Availability\ConflictChecker;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RescheduleBooking
{
    public function __construct(private ConflictChecker $conflicts) {}

    public function handle(Booking $booking, Carbon $newStartUtc, ?int $newStaffId = null): Booking
    {
        $service = $booking->service;
        $staffId = $newStaffId ?? $booking->staff_id;
        $newEndUtc = $newStartUtc->copy()->addMinutes($service->duration_min);

        return DB::transaction(function () use ($booking, $service, $newStartUtc, $newEndUtc, $staffId) {
            Booking::query()
                ->where('business_id', $booking->business_id)
                ->when($staffId, fn ($q) => $q->where('staff_id', $staffId))
                ->where('starts_at', '>=', now()->subDay())
                ->lockForUpdate()
                ->get();

            $conflict = $this->conflicts->hasConflict(
                businessId: $booking->business_id,
                staffId: $staffId,
                resourceId: $booking->resource_id,
                start: $newStartUtc,
                end: $newEndUtc,
                bufferBefore: $service->buffer_before,
                bufferAfter: $service->buffer_after,
                ignoreBookingId: $booking->id,
            );

            if ($conflict) {
                throw ValidationException::withMessages([
                    'slot' => __('That new time is not available. Please pick another slot.'),
                ]);
            }

            $booking->update([
                'starts_at' => $newStartUtc,
                'ends_at' => $newEndUtc,
                'staff_id' => $staffId,
                'status' => 'confirmed',
                'reminded_at' => null,
            ]);

            return $booking->fresh();
        });
    }
}
