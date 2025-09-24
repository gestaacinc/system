<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            // If the request is for an admin route, redirect to the admin login page.
            if ($request->is('admin/*')) {
                return route('admin.login');
            }
            // Otherwise, use the default student login page.
            return route('login');
        }
        return null;
    }
}