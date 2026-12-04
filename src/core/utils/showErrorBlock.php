<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

use function MyApp\Core\validation\getErrorNotifications;

function showErrorBlock(array $errordata, string $fieldname): void
{
    $notifications = getErrorNotifications();
    
    if (isFieldPresent($errordata, $fieldname)) {
        foreach($errordata[$fieldname] as $errorname) {
            echo "<p class='text-red-500 text-xs italic'>{$notifications[$errorname]}</p>";
        }
    }
}