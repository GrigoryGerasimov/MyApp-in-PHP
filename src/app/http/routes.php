<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\App\models\Post;
use MyApp\App\models\Role;
use MyApp\Controllers\PostController;
use MyApp\Controllers\AboutController;
use MyApp\Controllers\RoleController;
use MyApp\Core\validation\Validator;
use MyApp\Db\DbQueryBuilder;
use MyApp\App\App;
use MyApp\Core\services\DbServiceProvider;
use MyApp\Controllers\AuthController;
use MyApp\Controllers\UserController;
use MyApp\App\models\User;

use function MyApp\Config\getDbConfig;
use function MyApp\Core\validation\getValidationRules;

function getRoutes(): void
{
    $connection = App::make(DbServiceProvider::class);
    
    $post = new Post(new DbQueryBuilder(dbName: 'posts'));
    $postsValidationRules = getValidationRules()['posts'];
    $postsValidator = new Validator($postsValidationRules, $post->fillable);
    $postController = new PostController($connection, $post, $postsValidator);
    
    $user = new User(new DbQueryBuilder(dbName: 'users'));
    $usersValidationRules = getValidationRules()['users'];
    $usersValidator = new Validator($usersValidationRules, $user->fillable);
    $userController = new UserController($connection, $user, $usersValidator);
    
    $role = new Role(new DbQueryBuilder(dbName: 'roles'));
    $roleController = new RoleController($connection, $role);
    
    $aboutController = new AboutController($connection);
    $authController = new AuthController($connection, $user, $usersValidator);
    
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