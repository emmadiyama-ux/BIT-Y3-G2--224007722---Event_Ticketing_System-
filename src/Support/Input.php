<?php
declare(strict_types=1);

namespace App\Support;

final class Input
{
    public static function getString(string $key, string $default = ''): string
    {
        $value = $_GET[$key] ?? null;
        return is_string($value) ? $value : $default;
    }

    public static function postString(string $key, string $default = ''): string
    {
        $value = $_POST[$key] ?? null;
        return is_string($value) ? $value : $default;
    }

    public static function postInt(string $key): int
    {
        $value = $_POST[$key] ?? null;
        if (!is_string($value) && !is_int($value)) {
            return 0;
        }
        $integer = filter_var($value, FILTER_VALIDATE_INT);
        return $integer === false ? 0 : $integer;
    }
}
