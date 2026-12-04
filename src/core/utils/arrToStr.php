<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

function arrToStr(array|string $input, bool $quotes = false): ?string
{
    if ($quotes) {
        $input = array_map(fn ($inputitem) => "'$inputitem'", $input);
    }
    
    return is_array($input) ? !empty($input) ? implode(', ', $input) : null : $input;
}