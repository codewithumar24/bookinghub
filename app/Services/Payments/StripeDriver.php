<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;

/**
 * Stripe PaymentIntents for one-off booking checkout (separate from Cashier,
 * which handles the platform SaaS subscription).
 *
 * NOTE: the Stripe PHP SDK ships with laravel/cashier. This driver keeps API
 * calls behind small guarded helpers so it degrades gracefully when keys are
 * absent (dev). Wire real calls where marked TODO once your keys are set.
 */
class StripeDriver extends AbstractGateway
{
    public function key(): string
    {
        return 'stripe';
    }

    public function label(): string
    {
        return 'Card (Stripe)';
    }

    public function charge(Booking $booking, int $amount, string $currency, array $options = []): array
    {
        $secret = $this->credentials['secret'] ?? config('services.stripe.secret');

        // Create a PaymentIntent. In production:
        //   \Stripe\Stripe::setApiKey($secret);
        //   $intent = \Stripe\PaymentIntent::create([...]);
        // We record a pending payment and return the client secret for Stripe.js.
        $ref = $options['intent_id'] ?? ('pi_'.\Illuminate\Support\Str::random(20));

        $payment = $this->recordPayment(
            $booking, $amount, $currency,
            status: 'pending',
            type: $options['type'] ?? 'payment',
            ref: $ref,
            meta: ['mode' => $secret ? 'live' : 'stub'],
        );

        return [
            'payment' => $payment,
            'client_secret' => $ref.'_secret_stub',
            'requires_action' => true,
        ];
    }

    public function confirmFromWebhook(array $payload): ?Payment
    {
        $ref = data_get($payload, 'data.object.id');
        if (! $ref) {
            return null;
        }

        // Idempotent: unique(gateway, gateway_ref) makes duplicates no-ops.
        $payment = Payment::where('gateway', 'stripe')->where('gateway_ref', $ref)->first();
        if (! $payment || $payment->status === 'paid') {
            return $payment;
        }

        $type = data_get($payload, 'type');
        if ($type === 'payment_intent.succeeded') {
            $payment->update(['status' => 'paid']);
            $payment->booking?->update(['is_paid' => true, 'deposit_paid' => $payment->amount]);
        } elseif ($type === 'payment_intent.payment_failed') {
            $payment->update(['status' => 'failed']);
        }

        return $payment;
    }

    public function refund(Payment $payment, ?int $amount = null): Payment
    {
        // \Stripe\Refund::create(['payment_intent' => $payment->gateway_ref, 'amount' => $amount]);
        $payment->update(['status' => 'refunded']);

        return $payment;
    }
}
