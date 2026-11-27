<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Usage in routes:  ->middleware('role_is:business_owner')
 * Thin wrapper over spatie roles that returns a friendly 403 view.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_if($user === null, 403);

        if (! $user->hasAnyRole($roles)) {
            abort(403, 'You do not have access to this area.');
        }

        return $next($request);
    }
}
