<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

function strNormalize(string $input): string
{
    $tagsstripped = htmlspecialchars(strip_tags($input), ENT_QUOTES);
    $normalized = (mb_strlen(string: $tagsstripped, encoding: 'UTF-8') > 0) ? mb_trim(string: $tagsstripped, encoding: 'UTF-8') : $tagsstripped;
    
    return strtolower($normalized);
}