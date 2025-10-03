<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        // Cek apakah user sudah login
        if (!$request->user()) {
            return redirect('/login')->with('error', 'Please login first');
        }

        // Cek apakah user memiliki role yang sesuai
        if ($request->user()->role !== $role) {
            // Log untuk debugging
            \Log::info('Role check failed', [
                'user_role' => $request->user()->role,
                'required_role' => $role,
                'user_id' => $request->user()->id
            ]);
            
            return redirect('/login')->with('error', 'Unauthorized access. Required role: ' . $role);
        }

        return $next($request);
    }
}