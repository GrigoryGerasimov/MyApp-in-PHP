<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

use MyApp\Core\exceptions\controllers\ExceptionController;

function sendJson(mixed $data, int|string $code): never
{
    if (!headers_sent()) {
        http_response_code($code);
        header('Content-Type: application/json; charset=UTF-8');
    }
    
    try {
        return json_encode($data, [JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE]);
    } catch (\Throwable $err) {
        (new ExceptionController($err))->handle();
    } finally {
        exit();
    }
}