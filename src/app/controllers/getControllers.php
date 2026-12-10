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
    
    $post = new Post(new DbQueryBuilder(dbName: 'posts'));
    $postsValidationRules = getValidationRules()['posts'];
    $postsValidator = new Validator($postsValidationRules, $post->fillable);
    $postController = new PostController($connection, $post, $postsValidator);
    new Paginator($post, $connection);
    
    $user = new User(new DbQueryBuilder(dbName: 'users'));
    $usersValidationRules = getValidationRules()['users'];
    $usersValidator = new Validator($usersValidationRules, $user->fillable);
    $userController = new UserController($connection, $user, $usersValidator);
    
    $role = new Role(new DbQueryBuilder(dbName: 'roles'));
    $roleController = new RoleController($connection, $role);
    
    $aboutController = new AboutController($connection);
    $authController = new AuthController($connection, $user, $usersValidator);
    
    return [
        'postController' => $postController, 
        'userController' => $userController, 
        'roleController' => $roleController, 
        'aboutController' => $aboutController, 
        'authController' => $authController
    ];
}