<?php

namespace App\Models\Concerns;

use App\Models\Business;
use App\Scopes\BusinessScope;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Apply to any tenant-owned model (Service, Booking, Payment, ...).
 * - Registers the BusinessScope global scope.
 * - Auto-fills business_id on create when a tenant context is active.
 */
trait BelongsToBusiness
{
    public static function bootBelongsToBusiness(): void
    {
        static::addGlobalScope(new BusinessScope);

        static::creating(function ($model): void {
            if (empty($model->business_id) && TenantContext::businessId() !== null) {
                $model->business_id = TenantContext::businessId();
            }
        });
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
