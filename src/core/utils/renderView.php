<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

use MyApp\Core\exceptions\HeadersSentException;

use function MyApp\Core\utils\isValidHttpResponseCode;

function renderView(string $view, int|string $code, array $params = []): string|bool
{
    ob_start();
    if (!empty($params)) {
        extract($params, EXTR_OVERWRITE);
    }
    require TPL . $view;
    $renderedView = ob_get_clean();
    $validatedCode = isValidHttpResponseCode($code) ? $code : 500;
    http_response_code($validatedCode);
    if (!headers_sent()) {
        header('Content-Type: text/html; charset=UTF-8');
    } else {
        throw new HeadersSentException('Headers already sent', 500);
    }
    header('Content-type: text/html, charset=UTF-8');
    ob_end_flush();
    return $renderedView;
}