<?php
class View
{
    public static function render(string $view, array $data = []): string
    {
        $file = __DIR__ . '/../../views/' . $view . '.php';
        if (!file_exists($file)) {
            throw new RuntimeException("View not found: $view");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return ob_get_clean();
    }

    public static function partial(string $view, array $data = []): void
    {
        echo self::render($view, $data);
    }
}