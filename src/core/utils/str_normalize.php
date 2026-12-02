<?php


declare(strict_types=1);

error_reporting(E_ALL);

function str_normalize(string $input): string
{
    $tagsStripped = htmlspecialchars(strip_tags($input), ENT_QUOTES);
    
    $normalized = (mb_strlen($tagsStripped, 'UTF-8') > 0) ? trim($tagsStripped) : $tagsStripped;
    
    return strtolower($normalized);
}