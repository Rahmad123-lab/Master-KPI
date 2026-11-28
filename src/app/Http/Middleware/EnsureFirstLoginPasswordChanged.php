<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFirstLoginPasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user &&
            $user->isEmployee() &&
            $user->must_change_password &&
            ! $request->routeIs(
                'first-password.edit',
                'first-password.update',
                'logout'
            )
        ) {
            return redirect()->route('first-password.edit');
        }

        return $next($request);
    }
}