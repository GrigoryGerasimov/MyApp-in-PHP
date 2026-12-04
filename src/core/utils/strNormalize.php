<?php

declare(strict_types=1);

function strNormalize(string $input): string
{
    $tagsStripped = htmlspecialchars(strip_tags($input), ENT_QUOTES);
    $normalized = (mb_strlen($tagsStripped, 'UTF-8') > 0) ? mb_trim($tagsStripped) : $tagsStripped;
    
    return strtolower($normalized);
}