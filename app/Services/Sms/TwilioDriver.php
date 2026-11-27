<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;
use Throwable;

class TwilioDriver implements SmsProviderInterface
{
    public function __construct(
        private ?string $sid = null,
        private ?string $token = null,
        private ?string $from = null,
    ) {
        $this->sid ??= config('services.twilio.sid');
        $this->token ??= config('services.twilio.token');
        $this->from ??= config('services.twilio.from');
    }

    public function send(string $to, string $message): ?string
    {
        if (! $this->sid || ! $this->token) {
            Log::warning('Twilio credentials missing; SMS not sent.', compact('to'));

            return null;
        }

        try {
            $client = new \Twilio\Rest\Client($this->sid, $this->token);
            $result = $client->messages->create($to, [
                'from' => $this->from,
                'body' => $message,
            ]);

            return $result->sid;
        } catch (Throwable $e) {
            Log::error('Twilio send failed: '.$e->getMessage(), compact('to'));

            return null;
        }
    }
}
