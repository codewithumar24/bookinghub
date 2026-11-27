<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Default dev driver: writes the SMS to the log instead of hitting a provider.
 * Set SMS_DRIVER=twilio in production.
 */
class LogDriver implements SmsProviderInterface
{
    public function send(string $to, string $message): ?string
    {
        Log::channel('stack')->info("[SMS] to={$to} :: {$message}");

        return 'log_'.Str::random(12);
    }
}
