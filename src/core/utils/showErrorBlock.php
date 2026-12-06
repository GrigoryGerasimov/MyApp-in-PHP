<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

use function MyApp\Core\validation\getErrorNotifications;

function showErrorBlock(?array $errorData, string $fieldName): void
{
    $notifications = getErrorNotifications();
    
    if (isFieldPresent($errorData, $fieldName)) {
        foreach($errorData[$fieldName] as $errorName) {
            echo "<p class='text-red-500 text-xs italic'>{$notifications[$errorName]}</p>";
        }
    }
}