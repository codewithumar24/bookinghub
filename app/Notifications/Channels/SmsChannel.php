<?php

namespace App\Notifications\Channels;

use App\Services\Sms\SmsManager;
use Illuminate\Notifications\Notification;

/**
 * Enables `->via([... , 'sms'])` on any notification. The notification must
 * implement a `toSms($notifiable): string` method returning the message body.
 */
class SmsChannel
{
    public function __construct(private SmsManager $sms) {}

    public function send(object $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toSms')) {
            return;
        }

        $to = $notifiable->routeNotificationFor('sms', $notification);

        if (! $to) {
            return;
        }

        $this->sms->send($to, $notification->toSms($notifiable));
    }
}
