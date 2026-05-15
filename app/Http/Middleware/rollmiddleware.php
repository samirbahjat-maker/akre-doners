<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class rollmiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/admins/login');
        }

        $admin = Auth::guard('admin')->user();

        if (!in_array($admin->role, $roles, true)) {
            abort(403, 'Unauthorized action.');
        }
        return $next($request);
    }
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            // If the request is for admin routes
            if ($request->is('admins/*')) {
                return route('adminlogin'); // redirect to /admins/login
            }

            // Otherwise, redirect to user login
            return route('userlogin'); // redirect to /user/login
        }
    }
}
