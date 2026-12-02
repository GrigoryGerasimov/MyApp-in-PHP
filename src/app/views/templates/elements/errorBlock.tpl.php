<?php


declare(strict_types=1);

error_reporting(E_ALL);

function showErrorBlock(string $errorName): void
{
    $notifications = getErrorNotifications();
    
    echo "<p class='text-red-500 text-xs italic'>{$notifications[$errorName]}</p>";
        
}