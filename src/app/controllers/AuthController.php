<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Controllers\interfaces\LoginableInterface;
use MyApp\Controllers\interfaces\LogoutableInterface;
use MyApp\Controllers\interfaces\RegistrableInterface;

use function MyApp\Core\utils\renderView;

class AuthController implements 
    ControllerInterface,
    LoginableInterface,
    LogoutableInterface,
    RegistrableInterface
{
    public function login()
    {
        echo renderView('auth/login.tpl.php', 200);
        exit();
    }
    
    public function logout()
    {
        
    }
    
    public function register()
    {
        echo renderView('auth/register.tpl.php', 200);
        exit();
    }
}