<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Notifications\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Sent when a booking is confirmed. Delivered across mail + database +
 * broadcast + sms. Implements ShouldQueue so it never blocks the request.
 */
class BookingConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via(object $notifiable): array
    {
        $channels = ['mail'];

        // database + broadcast only make sense for a stored user account,
        // not for anonymous (guest) notifiables created via Notification::route().
        if (method_exists($notifiable, 'notifications')) {
            $channels[] = 'database';
            $channels[] = 'broadcast';
        }

        if ($notifiable->routeNotificationFor('sms', $this)) {
            $channels[] = SmsChannel::class;
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $b = $this->booking->loadMissing('service', 'business', 'staff');
        $localStart = $b->starts_at->copy()->setTimezone($b->business->timezone);

        return (new MailMessage)
            ->subject("Booking confirmed — {$b->service->name}")
            ->markdown('emails.booking-confirmed', [
                'booking' => $b,
                'localStart' => $localStart,
            ]);
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'booking_confirmed',
            'booking_id' => $this->booking->id,
            'reference' => $this->booking->reference,
            'title' => 'Booking confirmed',
            'message' => "{$this->booking->service->name} on ".$this->booking->starts_at->format('M j, g:i A'),
            'url' => route('customer.bookings.show', $this->booking),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'title' => 'Booking confirmed',
            'reference' => $this->booking->reference,
        ]);
    }

    public function toSms(object $notifiable): string
    {
        $b = $this->booking;
        $when = $b->starts_at->copy()->setTimezone($b->business->timezone)->format('M j, g:i A');

        return "{$b->business->name}: your booking {$b->reference} for {$b->service->name} is confirmed for {$when}.";
    }
}
