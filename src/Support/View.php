<?php
declare(strict_types=1);

namespace App\Support;

final class View
{
    public static function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $templatePath = __DIR__ . '/../Views/' . $template . '.php';
        if (!is_file($templatePath)) {
            throw new \RuntimeException('View not found.');
        }
        require __DIR__ . '/../Views/layouts/header.php';
        require $templatePath;
        require __DIR__ . '/../Views/layouts/footer.php';
    }
}
