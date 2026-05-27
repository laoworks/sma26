<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TimezoneMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Set zona waktu ke Ambon (WIT)
        date_default_timezone_set('Asia/Jayapura');
        Carbon::setLocale('id');

        return $next($request);
    }
}
