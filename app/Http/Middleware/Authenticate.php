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
            // If it's an admin route, redirect to home page (where login modal is)
            if ($request->is('admin/*')) {
                return route('home');
            }
            
            // For other routes, redirect to home page
            return route('home');
        }
        
        return null;
    }
}

