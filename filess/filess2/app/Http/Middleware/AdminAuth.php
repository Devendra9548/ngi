<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/** Same rule backendController already uses: admin must have the 'pswd' cookie. */
class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Cookie::has('pswd')) {
            return redirect('admin');
        }
        return $next($request);
    }
}
