<?php

namespace App\Helpers;

class TimeoutHelper
{
    public static function increaseTimeout()
    {
        set_time_limit(300);
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);
        ini_set('max_input_time', 300);
    }
}
