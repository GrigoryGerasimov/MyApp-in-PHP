<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\App\models\Post;
use MyApp\App\models\Role;
use MyApp\Controllers\PostController;
use MyApp\Controllers\AboutController;
use MyApp\Controllers\RoleController;
use MyApp\Core\exceptions\PageNotFoundException;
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
    try {
        Router::get('', [$postController, 'index']);
        
        Router::get('auth/login', [$authController, 'login']);
        Router::post('auth/login', [$authController, 'login']);
        Router::get('auth/logout', [$authController, 'logout'])::guard($roleController, ['user']);
        Router::get('auth/register', [$authController, 'register']);
        Router::post('auth/register', [$userController, 'store']);
        
        Router::get('about', [$aboutController, 'index']);
        
        Router::get('post/create', [$postController, 'create'])::guard($roleController, ['useraaaa']);
        Router::post('post/create', [$postController, 'store']);
        Router::get('post/{post}', [$postController, 'show']);
        Router::get('post/{post}/edit', [$postController, 'edit']);
        Router::patch('post/{post}/edit', [$postController, 'update']);
        Router::delete('post/{post}/delete', [$postController, 'destroy']);
    } catch (\UnhandledMatchError $err) {
        throw new PageNotFoundException($err->getMessage());
    }
}