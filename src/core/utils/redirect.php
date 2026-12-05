<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

use MyApp\Core\exceptions\HeadersSentException;

function redirect(string $path, int $code = 302)
{
    if(!headers_sent()) {
        $validatedCode = isValidHttpResponseCode($code) ? $code : 302;
        header('Location: ' . $path, true, $validatedCode);
    } else {
        throw new HeadersSentException('Headers already sent', 500);
    }
}