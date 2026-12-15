<?php

namespace App\Helpers;

use Carbon\Carbon;
use DateTimeZone;

class TimeZoneHelper
{
    public const PAKISTAN = 'Asia/Karachi';

    public const DAR_ES_SALAAM = 'Africa/Dar_es_Salaam';

    /**
     * Three clocks: Pakistan, Server, Africa (Dar es Salaam) + differences.
     */
    public static function threeClocks(?string $serverTimezone = null): array
    {
        $serverTimezone = $serverTimezone ?: date_default_timezone_get() ?: 'UTC';

        $nowUtc = Carbon::now('UTC');

        $pakistan = self::clockPayload($nowUtc, self::PAKISTAN, 'Pakistan');
        $server = self::clockPayload($nowUtc, $serverTimezone, 'Server');
        $dar = self::clockPayload($nowUtc, self::DAR_ES_SALAAM, 'Africa – Dar es Salaam');

        return [
            'pakistan' => $pakistan,
            'server' => $server,
            'dar_es_salaam' => $dar,
            'differences' => [
                'pakistan_vs_server' => self::diffBetween($pakistan, $server),
                'pakistan_vs_dar' => self::diffBetween($pakistan, $dar),
                'server_vs_dar' => self::diffBetween($server, $dar),
            ],
            'generated_at' => $nowUtc->toIso8601String(),
        ];
    }

    public static function threeClocksLines(?string $serverTimezone = null): array
    {
        $data = self::threeClocks($serverTimezone);

        return [
            'pakistan' => $data['pakistan']['display'].' · '.$data['pakistan']['offset'],
            'server' => $data['server']['display'].' · '.$data['server']['offset'].' ('.$data['server']['timezone'].')',
            'dar_es_salaam' => $data['dar_es_salaam']['display'].' · '.$data['dar_es_salaam']['offset'],
            'diff_pakistan_server' => $data['differences']['pakistan_vs_server']['label'],
            'diff_pakistan_dar' => $data['differences']['pakistan_vs_dar']['label'],
            'diff_server_dar' => $data['differences']['server_vs_dar']['label'],
        ];
    }

    public static function compareWithDarEsSalaam(string $localTimezone = self::PAKISTAN): array
    {
        $all = self::threeClocks($localTimezone);

        return [
            'local' => $all['pakistan'],
            'dar_es_salaam' => $all['dar_es_salaam'],
            'server' => $all['server'],
            'difference' => $all['differences']['pakistan_vs_dar'],
            'differences' => $all['differences'],
        ];
    }

    public static function summary(?string $serverTimezone = null): string
    {
        $d = self::threeClocks($serverTimezone);

        return sprintf(
            'Pakistan: %s | Server: %s | Dar es Salaam: %s | PK vs Dar: %s',
            $d['pakistan']['display'],
            $d['server']['display'],
            $d['dar_es_salaam']['display'],
            $d['differences']['pakistan_vs_dar']['label']
        );
    }

    private static function clockPayload(Carbon $nowUtc, string $timezone, string $label): array
    {
        $tz = new DateTimeZone($timezone);
        $local = $nowUtc->copy()->setTimezone($tz);

        return [
            'timezone' => $timezone,
            'label' => $label,
            'datetime' => $local->format('Y-m-d H:i:s'),
            'display' => $local->format('g:i A'),
            'date' => $local->format('l, F j, Y'),
            'offset' => $local->format('P'),
            'offset_seconds' => $tz->getOffset($nowUtc),
        ];
    }

    private static function diffBetween(array $a, array $b): array
    {
        $diffSeconds = $b['offset_seconds'] - $a['offset_seconds'];
        $diffHours = $diffSeconds / 3600;
        $abs = abs($diffHours);

        $hoursText = fmod($abs, 1.0) === 0.0
            ? (string) (int) $abs
            : rtrim(rtrim(number_format($abs, 2, '.', ''), '0'), '.');

        if ($diffHours == 0.0) {
            $label = "{$b['label']} is same offset as {$a['label']}";
        } elseif ($diffHours > 0) {
            $label = "{$b['label']} is {$hoursText} hour(s) ahead of {$a['label']}";
        } else {
            $label = "{$b['label']} is {$hoursText} hour(s) behind {$a['label']}";
        }

        return [
            'from' => $a['label'],
            'to' => $b['label'],
            'seconds' => $diffSeconds,
            'hours' => $diffHours,
            'hours_absolute' => $abs,
            'label' => $label,
            'is_ahead' => $diffHours > 0,
        ];
    }
}
