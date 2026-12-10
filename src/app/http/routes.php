<?php

declare(strict_types=1);

namespace MyApp\Http;

use function MyApp\Config\getDbConfig;
use function MyApp\Core\validation\getValidationRules;
use function MyApp\Controllers\getControllers;

function getRoutes(): void
{
    extract(getControllers(), EXTR_SKIP);
    
    Router::get('', [$postController, 'index']);
    
    Router::get('auth/login', [$authController, 'login'])::never($roleController, ['user', 'moderator', 'admin']);
    Router::post('auth/login', [$authController, 'login'])::never($roleController, ['user', 'moderator', 'admin']);
    Router::get('auth/logout', [$authController, 'logout'])::only($roleController, ['user', 'moderator', 'admin']);
    Router::get('auth/register', [$authController, 'register'])::never($roleController, ['user', 'moderator', 'admin']);
    Router::post('auth/register', [$userController, 'store'])::never($roleController, ['user', 'moderator', 'admin']);
        
    Router::get('about', [$aboutController, 'index']);
    
    Router::get('post/create', [$postController, 'create'])::only($roleController, ['user', 'moderator', 'admin']);
    Router::post('post/create', [$postController, 'store'])::only($roleController, ['user', 'moderator', 'admin']);
    
    Router::get('post/{post}', [$postController, 'show']);
    Router::get('post/{post}/edit', [$postController, 'edit'])::only($roleController, ['user', 'moderator', 'admin']);
    Router::patch('post/{post}/edit', [$postController, 'update'])::only($roleController, ['user', 'moderator', 'admin']);
    Router::delete('post/{post}/delete', [$postController, 'destroy'])::only($roleController, ['user', 'moderator', 'admin']);

    Router::dispatch();
    Router::error();
}