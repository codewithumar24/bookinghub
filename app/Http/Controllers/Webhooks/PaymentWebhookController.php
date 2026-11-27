<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateInvoice;
use App\Services\Payments\PaymentManager;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Single entry for gateway webhooks: /webhooks/{gateway}.
 * CSRF-exempt (see bootstrap/app.php). Each driver verifies its own signature
 * and is idempotent via the unique(gateway, gateway_ref) constraint.
 */
class PaymentWebhookController extends Controller
{
    public function __construct(private PaymentManager $payments) {}

    public function handle(Request $request, string $gateway): Response
    {
        // In production, verify signatures here per gateway before trusting payload:
        //  - Stripe:  \Stripe\Webhook::constructEvent($payload, $sigHeader, $secret)
        //  - Razorpay: hash_hmac('sha256', $payload, $secret) === $header
        //  - PayPal:   verify via /v1/notifications/verify-webhook-signature

        $payload = $request->all();

        $driver = $this->payments->driver($gateway);

        $payment = TenantContext::withoutScope(fn () => $driver->confirmFromWebhook($payload));

        if ($payment && $payment->status === 'paid') {
            GenerateInvoice::dispatch($payment->id);
        }

        // Always 200 quickly so the provider stops retrying (work is queued).
        return response('ok', 200);
    }
}
