<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

use function MyApp\Core\utils\isValidHttpResponseCode;

function renderView(string $view, int|string $code, array $params = []): string|bool
{
    ob_start();
    if (!empty($params)) {
        extract($params, EXTR_OVERWRITE);
    }
    require TPL . $view;
    $renderedview = ob_get_clean();
    $validatedcode = isValidHttpResponseCode($code) ? $code : 500;
    http_response_code($validatedcode);
    if (!headers_sent()) {
        header('Content-Type: text/html; charset=UTF-8');
    } else {
        echo "Headers already sent";
        ob_end_clean();
        exit();
    }
    header('Content-type: text/html, charset=UTF-8');
    ob_end_flush();
    return $renderedview;
}