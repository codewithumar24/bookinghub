<?php

namespace App\Services\Payments;

use App\Models\Business;
use InvalidArgumentException;

/**
 * Resolves a checkout gateway by key and injects the business's own
 * (encrypted, per-tenant) credentials.
 */
class PaymentManager
{
    /** @var array<string,class-string<PaymentGatewayInterface>> */
    protected array $drivers = [
        'stripe' => StripeDriver::class,
        'paypal' => PayPalDriver::class,
        'razorpay' => RazorpayDriver::class,
        'manual' => ManualDriver::class,
    ];

    public function driver(string $key): PaymentGatewayInterface
    {
        if (! isset($this->drivers[$key])) {
            throw new InvalidArgumentException("Unknown payment gateway [$key].");
        }

        return app($this->drivers[$key]);
    }

    public function forBusiness(Business $business, string $key): PaymentGatewayInterface
    {
        $creds = $business->gateway_credentials[$key] ?? [];

        $driver = $this->driver($key);

        return $driver instanceof AbstractGateway
            ? $driver->withCredentials($creds)
            : $driver;
    }

    /**
     * The gateways a business has switched on, as [key => label].
     *
     * @return array<string,string>
     */
    public function enabledFor(Business $business): array
    {
        $enabled = $business->settings['gateways'] ?? ['manual'];
        $out = [];

        foreach ($enabled as $key) {
            if (isset($this->drivers[$key])) {
                $out[$key] = $this->driver($key)->label();
            }
        }

        return $out ?: ['manual' => $this->driver('manual')->label()];
    }
}
