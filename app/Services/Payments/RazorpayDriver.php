<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;

/**
 * Razorpay — popular across South Asia. Order + checkout handle flow.
 * Scaffolded with the correct shape; drop in the SDK calls where marked.
 */
class RazorpayDriver extends AbstractGateway
{
    public function key(): string
    {
        return 'razorpay';
    }

    public function label(): string
    {
        return 'Razorpay (cards / UPI)';
    }

    public function charge(Booking $booking, int $amount, string $currency, array $options = []): array
    {
        $ref = 'order_'.\Illuminate\Support\Str::random(14);

        $payment = $this->recordPayment(
            $booking, $amount, $currency, status: 'pending',
            type: $options['type'] ?? 'payment', ref: $ref,
        );

        // TODO: $api->order->create([...]) and return order id to razorpay checkout.js
        return [
            'payment' => $payment,
            'client_secret' => $ref,
            'requires_action' => true,
        ];
    }

    public function confirmFromWebhook(array $payload): ?Payment
    {
        $ref = data_get($payload, 'payload.payment.entity.order_id');
        $payment = Payment::where('gateway', 'razorpay')->where('gateway_ref', $ref)->first();

        if ($payment && $payment->status !== 'paid' && data_get($payload, 'event') === 'payment.captured') {
            $payment->update(['status' => 'paid']);
            $payment->booking?->update(['is_paid' => true]);
        }

        return $payment;
    }

    public function refund(Payment $payment, ?int $amount = null): Payment
    {
        $payment->update(['status' => 'refunded']);

        return $payment;
    }
}
