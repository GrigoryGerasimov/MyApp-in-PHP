<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

function isValidHttpResponseCode(int|string $code): bool
{
    if (is_string($code)) {
        $code = intval($code);
    }
    
    return $code >= 100 && $code <= 599;
}