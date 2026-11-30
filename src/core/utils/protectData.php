<?php


declare(strict_types=1);

error_reporting(E_ALL);

function protectData(string $input): string
{
    return !empty($input) ? htmlspecialchars(strip_tags(trim($input))) : '';
}