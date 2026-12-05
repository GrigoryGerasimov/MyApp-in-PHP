<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

use MyApp\Core\exceptions\UnauthorizedAccessException;
use MyApp\Core\exceptions\controllers\ExceptionController;

function guard(string $constName)
{
    try {
        defined($constName) || throw new UnauthorizedAccessException('Accesso no autorizado', 403);
    } catch (UnauthorizedAccessException $err) {
        (new ExceptionController($err))->debug();
    }
}