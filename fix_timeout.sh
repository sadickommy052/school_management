#!/bin/bash

echo "Fixing timeout issues..."

# Create timeout middleware
cat > app/Http/Middleware/TimeoutMiddleware.php << 'TIMEOUT'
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
TIMEOUT

echo "✅ Timeout middleware created"

# Clear cache
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
composer dump-autoload

echo "✅ Cache cleared"

echo "Now run: php artisan serve --timeout=600"
