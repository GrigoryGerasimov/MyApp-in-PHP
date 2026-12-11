<?php

declare(strict_types=1);

namespace MyApp\Core\middleware\traits;

use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Core\alerting\enums\FailureAlertEnum;

use function MyApp\Core\utils\redirect;
use function MyApp\Core\middleware\checkAuth;

trait GuardTrait
{
    public static function guard(ControllerInterface $roleController, array $userRoles): void
    {
        if (is_null(checkAuth())) {
            $_SESSION['failure'] = FailureAlertEnum::UNAUTHENTICATED->value;
            redirect('/auth/login');
        }
        $roleTitle = $roleController->get(checkAuth()['role'])['title'];
        $roleValidated = in_array($roleTitle, $userRoles, true);
        if (!$roleValidated) {
            $_SESSION['failure'] = FailureAlertEnum::UNAUTHORIZED->value;
            redirect('/');
        }
    }
}