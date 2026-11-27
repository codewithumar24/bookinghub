<?php

namespace App\Services\Payments;

use App\Models\Booking;
use App\Models\Payment;

/**
 * Every checkout gateway (Stripe, PayPal, Razorpay, Manual) implements this.
 * Money is always in integer minor units (cents/paise) to avoid float rounding.
 */
interface PaymentGatewayInterface
{
    /** Machine key: stripe | paypal | razorpay | manual. */
    public function key(): string;

    /** Human label for the UI. */
    public function label(): string;

    /**
     * Begin a charge. Returns data the frontend needs to complete payment
     * (e.g. a redirect URL, a client secret, or a "confirm at venue" marker).
     *
     * @param  array<string,mixed>  $options
     * @return array{payment:Payment, redirect_url?:string, client_secret?:string, requires_action:bool}
     */
    public function charge(Booking $booking, int $amount, string $currency, array $options = []): array;

    /**
     * Verify + finalize an incoming webhook/callback. Must be idempotent:
     * duplicate provider events (same gateway_ref) are ignored.
     *
     * @param  array<string,mixed>  $payload
     */
    public function confirmFromWebhook(array $payload): ?Payment;

    /** Issue a full or partial refund for a completed payment. */
    public function refund(Payment $payment, ?int $amount = null): Payment;
}
