<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class AdminOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
{
    $user = $request->user();

    // Make role check case-insensitive
    $userRole = strtolower($user->role ?? '');

    if (!$user || $userRole !== 'admin') {
        abort(403, 'Unauthorized action.');
    }

    return $next($request);
}

    
}
