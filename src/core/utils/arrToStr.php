<?php


declare(strict_types=1);

error_reporting(E_ALL);

function arrToStr(array|string $input, bool $quotes = false): ?string
{
    if ($quotes) {
        
        $input = array_map(fn($inputItem) => "'$inputItem'", $input);
        
    }
    
    return is_array($input) ? !empty($input) ? implode(', ', $input) : null : $input;
}