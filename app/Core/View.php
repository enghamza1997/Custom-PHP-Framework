<?php
namespace App\Core;

final class View
{
    public static function render(string $view, array $data = []): void
    {
        $viewFile = __DIR__ . '/../Views/' . str_replace('.', '/', $view) . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("View not found: $viewFile");
        }

        extract($data, EXTR_SKIP);

        $layout = __DIR__ . '/../Views/layouts/app.php';
        require $layout;
        exit;
    }
}
