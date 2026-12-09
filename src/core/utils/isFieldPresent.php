<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

function isFieldPresent(?array $data, string $fieldName)
{
    return isset($data) && !empty($data) && isset($data[$fieldName]) && !empty($data[$fieldName]);
}