<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOwner
{
    /**
     * Allow the request only when the signed-in user is the portfolio owner.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->is_owner, 403, 'Only the portfolio owner can manage this portfolio.');

        return $next($request);
    }
}
