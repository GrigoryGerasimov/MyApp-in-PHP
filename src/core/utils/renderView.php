<?php

declare(strict_types=1);

function renderView(string $view, int|string $code, array $params = []): string|bool
{
    ob_start();
    if (!empty($params)) {
        extract($params, EXTR_OVERWRITE);
    }
    require VIEWS . '/templates/' . $view;
    $renderedView = ob_get_clean();
    $validatedCode = isValidHttpResponseCode($code) ? $code : 500;
    http_response_code($validatedCode);
    if (!headers_sent($filename, $line)) {
        header('Content-Type: text/html; charset=UTF-8');
    } else {
        echo "Headers already sent in $filename on line $line";
        ob_end_clean();
        exit();
    }
    header('Content-type: text/html, charset=UTF-8');
    ob_end_flush();
    return $renderedView;
}