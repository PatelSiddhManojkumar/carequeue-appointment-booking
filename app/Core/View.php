<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = base_path('resources/views/' . $view . '.php');

        require base_path('resources/views/layouts/app.php');
    }
}
