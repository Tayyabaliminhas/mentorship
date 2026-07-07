<?php

namespace App\Helpers;

class Settings
{
    public static function perPage(): int
    {
        return (int) config('app.per_page', 10);
    }

    public static function dateTimeFormat(): string
    {
        return config('app.date_time_format', 'Y-m-d H:i:s');
    }
}
