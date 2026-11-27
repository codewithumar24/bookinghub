<?php

namespace App\Services\Sms;

class SmsManager
{
    public function driver(?string $name = null): SmsProviderInterface
    {
        $name ??= config('services.sms.driver', 'log');

        return match ($name) {
            'twilio' => app(TwilioDriver::class),
            default => app(LogDriver::class),
        };
    }

    public function send(string $to, string $message): ?string
    {
        return $this->driver()->send($to, $message);
    }
}
