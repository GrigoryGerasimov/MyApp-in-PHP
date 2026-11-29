<?php


declare(strict_types=1);

error_reporting(E_ALL);

function arrToStr(array|string $input): ?string
{
    return is_array($input) ? !empty($input) ? implode(', ', $input) : null : $input;
}