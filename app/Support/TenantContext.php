<?php

namespace App\Support;

/**
 * Holds the "current business" for the lifetime of a request.
 *
 * Set by EnsureTenantScope middleware for business_owner / staff routes.
 * super_admin and customer routes leave scoping OFF so they can query across
 * tenants (marketplace, admin panel, a customer's bookings across businesses).
 */
class TenantContext
{
    protected static ?int $businessId = null;

    protected static bool $scoping = false;

    public static function set(?int $businessId): void
    {
        static::$businessId = $businessId;
        static::$scoping = $businessId !== null;
    }

    public static function businessId(): ?int
    {
        return static::$businessId;
    }

    public static function shouldScope(): bool
    {
        return static::$scoping;
    }

    /** Temporarily run a callback without tenant scoping (e.g. cross-tenant reads). */
    public static function withoutScope(callable $callback): mixed
    {
        $previousScoping = static::$scoping;
        $previousId = static::$businessId;

        static::$scoping = false;

        try {
            return $callback();
        } finally {
            static::$scoping = $previousScoping;
            static::$businessId = $previousId;
        }
    }

    public static function clear(): void
    {
        static::$businessId = null;
        static::$scoping = false;
    }
}
