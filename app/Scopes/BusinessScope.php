<?php

namespace App\Scopes;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Global scope that constrains every query on a tenant-owned model to the
 * currently active business_id. Combined with EnsureTenantScope middleware,
 * this guarantees a business_owner / staff can never read another tenant's rows.
 *
 * super_admin bypasses the scope (see TenantContext::shouldScope()).
 */
class BusinessScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! TenantContext::shouldScope()) {
            return;
        }

        $businessId = TenantContext::businessId();

        if ($businessId !== null) {
            $builder->where($model->getTable().'.business_id', $businessId);
        }
    }
}
