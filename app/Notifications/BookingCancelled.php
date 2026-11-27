<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCancelled extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking, public bool $refundDue = false) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject("Booking cancelled — {$this->booking->reference}")
            ->line("Your booking {$this->booking->reference} has been cancelled.");

        if ($this->refundDue) {
            $mail->line('A refund is being processed and will appear within a few business days.');
        }

        return $mail->line('We hope to see you again soon.');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'booking_cancelled',
            'booking_id' => $this->booking->id,
            'title' => 'Booking cancelled',
            'message' => "Booking {$this->booking->reference} was cancelled.",
            'url' => route('customer.bookings.index'),
        ];
    }
}
