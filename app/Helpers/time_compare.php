<?php

use App\Helpers\TimeZoneHelper;

if (! function_exists('tw_three_clocks')) {
    function tw_three_clocks(?string $serverTimezone = null): array
    {
        return TimeZoneHelper::threeClocks($serverTimezone);
    }
}

if (! function_exists('tw_current_times')) {
    function tw_current_times(?string $localTimezone = null): array
    {
        return TimeZoneHelper::compareWithDarEsSalaam($localTimezone ?: TimeZoneHelper::PAKISTAN);
    }
}

if (! function_exists('tw_time_summary')) {
    function tw_time_summary(?string $serverTimezone = null): string
    {
        return TimeZoneHelper::summary($serverTimezone);
    }
}