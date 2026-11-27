<?php

namespace App\Actions\Booking;

use App\Models\Booking;
use App\Models\Business;
use App\Models\Service;
use App\Models\User;
use App\Notifications\BookingConfirmed;
use App\Services\Availability\ConflictChecker;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateBooking
{
    public function __construct(private ConflictChecker $conflicts) {}

    /**
     * @param  array{
     *   staff_id?:int|null, resource_id?:int|null,
     *   guest_name?:string|null, guest_email?:string|null, guest_phone?:string|null,
     *   notes?:string|null, source?:string
     * }  $data
     *
     * @throws ValidationException when the slot was taken between display and commit.
     */
    public function handle(
        Business $business,
        Service $service,
        Carbon $startUtc,
        ?User $customer = null,
        array $data = [],
    ): Booking {
        $endUtc = $startUtc->copy()->addMinutes($service->duration_min);
        $staffId = $data['staff_id'] ?? null;
        $resourceId = $data['resource_id'] ?? null;

        return DB::transaction(function () use ($business, $service, $startUtc, $endUtc, $staffId, $resourceId, $customer, $data) {
            // Lock the tenant's future bookings for this staff so two concurrent
            // requests can't both pass the conflict check for the same slot.
            Booking::query()
                ->where('business_id', $business->id)
                ->when($staffId, fn ($q) => $q->where('staff_id', $staffId))
                ->where('starts_at', '>=', now()->subDay())
                ->lockForUpdate()
                ->get();

            $conflict = $this->conflicts->hasConflict(
                businessId: $business->id,
                staffId: $staffId,
                resourceId: $resourceId,
                start: $startUtc,
                end: $endUtc,
                bufferBefore: $service->buffer_before,
                bufferAfter: $service->buffer_after,
            );

            if ($conflict) {
                throw ValidationException::withMessages([
                    'slot' => __('Sorry, that time was just booked. Please choose another slot.'),
                ]);
            }

            $booking = Booking::create([
                'business_id' => $business->id,
                'customer_id' => $customer?->id,
                'service_id' => $service->id,
                'staff_id' => $staffId,
                'resource_id' => $resourceId,
                'guest_name' => $data['guest_name'] ?? null,
                'guest_email' => $data['guest_email'] ?? null,
                'guest_phone' => $data['guest_phone'] ?? null,
                'starts_at' => $startUtc,
                'ends_at' => $endUtc,
                'status' => 'confirmed',
                'price' => $service->price,
                'notes' => $data['notes'] ?? null,
                'source' => $data['source'] ?? 'public',
            ]);

            // Notify the customer (mail + database + broadcast + sms) via the queue.
            if ($notifiable = $booking->customer) {
                $notifiable->notify(new BookingConfirmed($booking));
            } elseif ($booking->guest_email) {
                \Illuminate\Support\Facades\Notification::route('mail', $booking->guest_email)
                    ->route('sms', $booking->guest_phone)
                    ->notify(new BookingConfirmed($booking));
            }

            return $booking;
        });
    }
}
