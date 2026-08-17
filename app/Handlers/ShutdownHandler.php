<?php

namespace App\Handlers;

use function App\dd;

class ShutdownHandler
{
    public function __invoke(): void
    {
        $error = error_get_last();
        if ($error) {
            http_response_code(500);
            dd($error);
        }
    }
}
