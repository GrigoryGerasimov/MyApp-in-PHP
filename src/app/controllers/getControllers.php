<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\App\App;
use MyApp\App\models\Post;
use MyApp\App\models\Role;
use MyApp\App\models\User;
use MyApp\Core\pagination\Paginator;
use MyApp\Core\services\DbServiceProvider;
use MyApp\Core\validation\Validator;
use MyApp\Db\DbQueryBuilder;

use function MyApp\Core\validation\getValidationRules;

function getControllers(): array
{
    $connection = App::make(DbServiceProvider::class);
    
    $postQueryBuilder = new DbQueryBuilder(dbName: 'posts');
    $post = new Post($postQueryBuilder);
    $postsValidationRules = getValidationRules()['posts'];
    $postsValidator = new Validator($postsValidationRules, $post->fillable);
    $postController = new PostController($connection, $post, $postsValidator);
    new Paginator($post, $connection);
    
    $userQueryBuilder = new DbQueryBuilder(dbName: 'users');
    $user = new User($userQueryBuilder);
    $usersValidationRules = getValidationRules()['users'];
    $usersValidator = new Validator($usersValidationRules, $user->fillable, $connection, $userQueryBuilder);
    $userController = new UserController($connection, $user, $usersValidator);
    
    $roleQueryBuilder = new DbQueryBuilder(dbName: 'roles');
    $role = new Role($roleQueryBuilder);
    $roleController = new RoleController($connection, $role);
    
    $aboutController = new AboutController($connection);
    
    $authValidationRules = getValidationRules()['auth'];
    $authValidator = new Validator($authValidationRules, $user->fillable);
    $authController = new AuthController($connection, $user, $authValidator);
    
    return [
        'postController' => $postController, 
        'userController' => $userController, 
        'roleController' => $roleController, 
        'aboutController' => $aboutController, 
        'authController' => $authController
    ];
}