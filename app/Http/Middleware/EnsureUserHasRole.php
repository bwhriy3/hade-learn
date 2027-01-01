<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Role-based access control (FR-05).
 * Usage in routes: ->middleware('role:admin') or ->middleware('role:tutor,admin')
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole(...$roles)) {
            abort(403, __('You do not have permission to open this page.'));
        }

        if ($user->status === 'suspended') {
            abort(403, __('Your account has been suspended.'));
        }

        return $next($request);
    }
}
