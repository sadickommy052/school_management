<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TimeoutMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        set_time_limit(600);
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time', 600);
        ini_set('max_input_time', 600);
        return $next($request);
    }
}
