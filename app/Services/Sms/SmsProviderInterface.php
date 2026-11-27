<?php

namespace App\Services\Sms;

interface SmsProviderInterface
{
    /**
     * Send an SMS. Returns a provider message id on success, or null on failure.
     */
    public function send(string $to, string $message): ?string;
}
