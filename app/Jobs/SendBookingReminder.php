<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Notifications\BookingReminder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class SendBookingReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $bookingId) {}

    public function handle(): void
    {
        $booking = Booking::withoutGlobalScopes()->with(['service', 'business'])->find($this->bookingId);

        if (! $booking || $booking->reminded_at || ! in_array($booking->status, ['pending', 'confirmed'], true)) {
            return;
        }

        if ($booking->customer) {
            $booking->customer->notify(new BookingReminder($booking));
        } elseif ($booking->guest_email) {
            Notification::route('mail', $booking->guest_email)
                ->route('sms', $booking->guest_phone)
                ->notify(new BookingReminder($booking));
        }

        $booking->forceFill(['reminded_at' => now()])->save();
    }
}
