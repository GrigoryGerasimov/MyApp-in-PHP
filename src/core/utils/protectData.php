<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

function protectData(string $input): string
{
    return !empty($input) ? htmlspecialchars(strip_tags(mb_trim(string: $input, encoding: 'UTF-8'))) : '';
}