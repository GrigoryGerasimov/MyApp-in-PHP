<?php


declare(strict_types=1);

use MyApp\App\core\exceptions\UnauthorizedAccessException;


error_reporting(E_ALL);

function guard(string $constName)
{
    try {
        
        defined($constName) || throw new UnauthorizedAccessException('Sorry, but access forbidden', 403);
        
    } catch (UnauthorizedAccessException $err) {
        
        $err->informUser();
        
    }
}