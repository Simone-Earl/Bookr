<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    // If the user is logged in AND is an admin, let them through
    if (auth()->check() && auth()->user()->is_admin) {
        return $next($request);
    }

    // Otherwise, throw a 403 Forbidden error
    abort(403, 'Unauthorized. Admin access only.');
}
}
