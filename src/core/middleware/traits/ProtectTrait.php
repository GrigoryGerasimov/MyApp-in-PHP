<?php

declare(strict_types=1);

namespace MyApp\Core\middleware\traits;

use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Core\alerting\enums\FailureAlertEnum;

use function MyApp\Core\middleware\checkAuth;
use function MyApp\Core\utils\redirect;

trait ProtectTrait
{
    public static function protect(ControllerInterface $roleController, array $userRoles): void
    {
        if (!is_null(checkAuth())) {
            $roleTitle = $roleController->get(checkAuth()['role'])['title'];
            $roleValidated = in_array($roleTitle, $userRoles, true);
            if ($roleValidated) {
                $_SESSION['failure'] = FailureAlertEnum::ACCESS_ROLE_MISSING->value;
                redirect('/');
            }
        }
    }
}