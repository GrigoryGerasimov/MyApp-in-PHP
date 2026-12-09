<?php

declare(strict_types=1);

namespace MyApp\Core\middleware\traits;

use MyApp\Controllers\interfaces\ControllerInterface;

use function MyApp\Core\utils\redirect;
use function MyApp\Core\middleware\checkAuth;

trait GuardTrait
{
    public static function guard(ControllerInterface $roleController, array $userRoles): void
    {
        if (is_null(checkAuth())) {
            $_SESSION['failure'] = 'sólo usuarios autorizados pueden acceder a esta sección';
            redirect('/auth/login');
        }
        $roleTitle = $roleController->get(checkAuth()['role'])['title'];
        $roleValidated = in_array($roleTitle, $userRoles, true);
        if (!$roleValidated) {
            $_SESSION['failure'] = 'desafortunadamente no estás autorizad@ para acceder a esta sección';
            redirect('/');
        }
    }
}