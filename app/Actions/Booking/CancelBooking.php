<?php

namespace App\Actions\Booking;

use App\Models\Booking;
use App\Notifications\BookingCancelled;

class CancelBooking
{
    /**
     * Cancel a booking, honouring the business cancellation policy
     * (cutoff hours) to decide whether a refund is due.
     *
     * @return array{booking:Booking, refund_due:bool}
     */
    public function handle(Booking $booking, ?string $reason = null, bool $byBusiness = false): array
    {
        $policy = $booking->business->settings['cancellation'] ?? [];
        $cutoffHours = (int) ($policy['cutoff_hours'] ?? 24);

        $withinCutoff = now()->diffInHours($booking->starts_at, false) >= $cutoffHours;
        $refundDue = $booking->is_paid && ($byBusiness || $withinCutoff);

        $booking->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
        ]);

        $recipientEmail = $booking->customerEmail();

        if ($booking->customer) {
            $booking->customer->notify(new BookingCancelled($booking, $refundDue));
        } elseif ($recipientEmail) {
            \Illuminate\Support\Facades\Notification::route('mail', $recipientEmail)
                ->notify(new BookingCancelled($booking, $refundDue));
        }

        return ['booking' => $booking, 'refund_due' => $refundDue];
    }
}
