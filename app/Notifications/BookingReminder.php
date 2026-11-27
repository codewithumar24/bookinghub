<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Notifications\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via(object $notifiable): array
    {
        $channels = ['mail', 'database'];

        if ($notifiable->routeNotificationFor('sms', $this)) {
            $channels[] = SmsChannel::class;
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $when = $this->booking->starts_at->copy()
            ->setTimezone($this->booking->business->timezone)
            ->format('l, M j \a\t g:i A');

        return (new MailMessage)
            ->subject('Reminder: your upcoming appointment')
            ->greeting('See you soon!')
            ->line("This is a reminder for your {$this->booking->service->name} appointment.")
            ->line("When: {$when}")
            ->line("Where: {$this->booking->business->name}")
            ->action('View booking', route('customer.bookings.show', $this->booking));
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'booking_reminder',
            'booking_id' => $this->booking->id,
            'title' => 'Upcoming appointment',
            'message' => "{$this->booking->service->name} — ".$this->booking->starts_at->diffForHumans(),
            'url' => route('customer.bookings.show', $this->booking),
        ];
    }

    public function toSms(object $notifiable): string
    {
        $when = $this->booking->starts_at->copy()
            ->setTimezone($this->booking->business->timezone)->format('M j, g:i A');

        return "Reminder: {$this->booking->service->name} at {$this->booking->business->name} on {$when}. Ref {$this->booking->reference}.";
    }
}
