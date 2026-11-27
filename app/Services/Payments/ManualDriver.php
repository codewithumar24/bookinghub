<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;

/**
 * Bank transfer / cash-at-venue. The business owner confirms receipt manually
 * from their dashboard, which flips the payment to "paid".
 */
class ManualDriver extends AbstractGateway
{
    public function key(): string
    {
        return 'manual';
    }

    public function label(): string
    {
        return 'Pay at venue / Bank transfer';
    }

    public function charge(Booking $booking, int $amount, string $currency, array $options = []): array
    {
        $payment = $this->recordPayment(
            $booking, $amount, $currency,
            status: 'pending',
            type: $options['type'] ?? 'payment',
            ref: 'manual_'.$booking->reference,
            meta: ['instructions' => $this->credentials['instructions'] ?? 'Pay on arrival.'],
        );

        return ['payment' => $payment, 'requires_action' => false];
    }

    public function confirmFromWebhook(array $payload): ?Payment
    {
        return null; // no webhook; confirmed by owner in dashboard
    }

    public function refund(Payment $payment, ?int $amount = null): Payment
    {
        $payment->update(['status' => 'refunded']);

        return $payment;
    }
}
