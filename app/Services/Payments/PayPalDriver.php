<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;

/**
 * PayPal Orders API. Redirect-based approval flow.
 * Scaffolded with the correct shape; drop in the REST calls where marked.
 */
class PayPalDriver extends AbstractGateway
{
    public function key(): string
    {
        return 'paypal';
    }

    public function label(): string
    {
        return 'PayPal';
    }

    public function charge(Booking $booking, int $amount, string $currency, array $options = []): array
    {
        $ref = 'pp_'.\Illuminate\Support\Str::random(17);

        $payment = $this->recordPayment(
            $booking, $amount, $currency, status: 'pending',
            type: $options['type'] ?? 'payment', ref: $ref,
        );

        // TODO: create PayPal order, capture approve link.
        $approveUrl = route('booking.pay.return', ['payment' => $payment->id]);

        return ['payment' => $payment, 'redirect_url' => $approveUrl, 'requires_action' => true];
    }

    public function confirmFromWebhook(array $payload): ?Payment
    {
        $ref = data_get($payload, 'resource.id');
        $payment = Payment::where('gateway', 'paypal')->where('gateway_ref', $ref)->first();

        if ($payment && $payment->status !== 'paid' && data_get($payload, 'event_type') === 'PAYMENT.CAPTURE.COMPLETED') {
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
