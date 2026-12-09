<?php
declare(strict_types=1);

namespace App\Support;

final class Url
{
    public static function route(string $route, array $parameters = []): string
    {
        $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $query = http_build_query(array_merge(['r' => $route], $parameters));
        return $script . '?' . $query;
    }
}
