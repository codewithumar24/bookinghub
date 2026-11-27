<?php

namespace App\Http\Middleware;

use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Activates tenant scoping for business_owner / staff routes by resolving the
 * user's current business and pushing it into TenantContext. Once set, the
 * BusinessScope global scope filters every tenant-owned query automatically.
 */
class EnsureTenantScope
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ($user->isBusinessOwner() || $user->isStaff())) {
            $business = $user->currentBusiness();

            abort_if($business === null, 403, 'No business is associated with your account.');
            abort_if($business->status === 'suspended', 403, 'This business account is suspended.');

            TenantContext::set($business->id);
            $request->attributes->set('business', $business);
            view()->share('currentBusiness', $business);
        }

        return $next($request);
    }
}
