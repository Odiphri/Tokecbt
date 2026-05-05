<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // If user is not authenticated, redirect to login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // If user has a role, check if it matches any of the allowed roles
        if ($user->role && in_array($user->role->slug, $roles)) {
            return $next($request);
        }

        // Redirect to appropriate dashboard if unauthorized
        if ($user->role) {
            return redirect()->route($user->role->slug . '.dashboard');
        }

        return redirect()->route('home');
    }
}
