<?php

declare(strict_types=1);

namespace MyApp\Core\middleware;

function checkAuth(): ?array
{
    return session_status() === PHP_SESSION_ACTIVE && array_key_exists('signedInUser', $_SESSION) ? $_SESSION['signedInUser'] : null;
}