<?php

namespace App\Actions;

class HomeAction implements ActionInterface
{

    public function handler(array $request): void
    {
        header('Content-Type: text/html; charset=utf-8');
        echo file_get_contents(APP_ROOT . '/views/home.html');
    }
}
