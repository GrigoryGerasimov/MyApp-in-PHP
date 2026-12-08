<?php

declare(strict_types=1);

namespace MyApp\Core\middleware;

function checkAuth(): ?array
{
    return array_key_exists('signedInUser', $_SESSION) ? $_SESSION['signedInUser'] : null;
}