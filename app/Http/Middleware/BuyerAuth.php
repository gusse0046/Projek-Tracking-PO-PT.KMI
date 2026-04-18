<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuyerAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('buyer')->check()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}