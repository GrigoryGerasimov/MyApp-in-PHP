<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

use function MyApp\Core\utils\protectData;

function getFormValue(string|int $key, ?array $arr = [], ?string $value = ''): string
{
    if (is_null($value)) {
        $value = '';
    }
    if (is_null($arr)) {
        $arr = [];
    }
    return array_key_exists($key, $arr) ? protectData($arr[$key]) : protectData($value);
}