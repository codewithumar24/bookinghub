<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;

abstract class AbstractGateway implements PaymentGatewayInterface
{
    /** Per-business credentials (decrypted), injected by PaymentManager. */
    protected array $credentials = [];

    public function withCredentials(array $credentials): static
    {
        $this->credentials = $credentials;

        return $this;
    }

    protected function recordPayment(Booking $booking, int $amount, string $currency, string $status, string $type = 'payment', ?string $ref = null, array $meta = []): Payment
    {
        return Payment::create([
            'business_id' => $booking->business_id,
            'booking_id' => $booking->id,
            'gateway' => $this->key(),
            'gateway_ref' => $ref,
            'amount' => $amount,
            'currency' => $currency,
            'status' => $status,
            'type' => $type,
            'meta' => $meta,
        ]);
    }
}
