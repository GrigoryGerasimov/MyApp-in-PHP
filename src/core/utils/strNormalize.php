<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

function strNormalize(string $input): string
{
    $tagsStripped = htmlspecialchars(strip_tags($input), ENT_QUOTES);
    $normalized = (mb_strlen(string: $tagsStripped, encoding: 'UTF-8') > 0) ? mb_trim(string: $tagsStripped, encoding: 'UTF-8') : $tagsStripped;
    
    return mb_strtolower(string: $normalized, encoding: 'UTF-8');
}