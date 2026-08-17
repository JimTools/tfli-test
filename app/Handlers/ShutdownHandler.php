<?php

namespace App\Handlers;

use function App\dd;

class ShutdownHandler
{
    private const  HTML = 'html';
    private const  JSON = 'json';

    public function __invoke(): void
    {
        $type = $this->contentNegotiation();
        $error = error_get_last();
        if ($error) {
            http_response_code(500);

            if($type  === self::JSON) {
                header('Content-Type: application/json');
                echo json_encode($error);
                exit;

            }
        }
    }

    private function contentNegotiation(): string
    {
        $accept = explode(',', getallheaders()['Accept'] ?? 'text/html');

        if (in_array('text/html', $accept)) {
            return self::HTML;
        }

        if (in_array('application/json', $accept)) {
            return self::JSON;
        }

        // not supported
        return self::HTML;

    }
}
