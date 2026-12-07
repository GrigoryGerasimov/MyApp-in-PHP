<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\App\models\Post;
use MyApp\Controllers\PostController;
use MyApp\Controllers\AboutController;
use MyApp\Core\exceptions\PageNotFoundException;
use MyApp\Core\validation\Validator;
use MyApp\Db\DbQueryBuilder;
use MyApp\App\App;
use MyApp\Core\services\DbServiceProvider;

use function MyApp\Config\getDbConfig;
use function MyApp\Core\validation\getValidationRules;
use MyApp\Controllers\AuthController;

function getRoutes(): void
{
    $connection = App::make(DbServiceProvider::class);
    $post = new Post(new DbQueryBuilder(dbName: 'posts'));
    $validationRules = getValidationRules();
    $validator = new Validator($validationRules, $post->fillable);
    $postController = new PostController($connection, $post, $validator);
    $aboutController = new AboutController($connection);
    $authController = new AuthController($connection);
    try {
        Router::get('', [$postController, 'index']);
        
        Router::get('login', [$authController, 'login']);
        Router::get('logout', [$authController, 'logout']);
        Router::get('register', [$authController, 'register']);
        
        Router::get('about', [$aboutController, 'index']);
        Router::get('post/create', [$postController, 'create']);
        Router::post('post/create', [$postController, 'store']);
        Router::get("post/{post}", [$postController, 'show']);
        Router::get("post/{post}/edit", [$postController, 'edit']);
        Router::patch("post/{post}/edit", [$postController, 'update']);
        Router::delete("post/{post}/delete", [$postController, 'destroy']);
    } catch (\UnhandledMatchError $err) {
        throw new PageNotFoundException($err->getMessage());
    }
}