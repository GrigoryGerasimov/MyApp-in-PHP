<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\App\models\Post;
use MyApp\Controllers\PostController;
use MyApp\Core\exceptions\PageNotFoundException;
use MyApp\Core\validation\Validator;
use MyApp\Db\DbConnector;
use MyApp\Db\DbQueryBuilder;
use MyApp\Db\PdoDsnBuilder;
use MyApp\Http\enums\HttpMethodsEnum;

use function MyApp\Config\getDbConfig;
use function MyApp\Core\validation\getValidationRules;
use MyApp\Controllers\AboutController;

function getRoutes(): void
{
    $dsnBuilder = new PdoDsnBuilder();
    $dsn = $dsnBuilder
    ->setDriver(getDbConfig()['driver'])
    ->setHost(getDbConfig()['host'])
    ->setPort(getDbConfig()['port'])
    ->setDbName(getDbConfig()['dbname'])
    ->setSslMode(getDbConfig()['sslmode'])
    ->buildDsn();
    $matches = [];
    $connection = DbConnector::init($dsn, getDbConfig()['username'], getDbConfig()['password'], getDbConfig()['options'])::getConnection();
    $post = new Post(new DbQueryBuilder(dbName: 'posts'));
    
    $validationRules = getValidationRules();
    $validator = new Validator($validationRules, $post->fillable);
    
    $postController = new PostController($connection, $post, $validator);
    $aboutController = new AboutController($connection);
    
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $requestUri = mb_trim(string: $path, characters: '/', encoding: 'UTF-8');
    $postId = preg_match('#^post/(\d+)#', $requestUri, $matches) ? $matches[1] : null;
    $serverRequestMethod = array_key_exists('REQUEST_METHOD', $_SERVER) ? $_SERVER['REQUEST_METHOD'] : 'GET';
    $httpRequestMethod = HttpMethodsEnum::getHttpRequestMethod($serverRequestMethod);
    
    $methods = array(
        'GET' => $httpRequestMethod === HttpMethodsEnum::GET,
        'POST' => $httpRequestMethod === HttpMethodsEnum::POST,
        'PATCH' => $httpRequestMethod === HttpMethodsEnum::PATCH,
        'DELETE' => $httpRequestMethod === HttpMethodsEnum::DELETE
    );
    
    try {
        match(true) {
            $requestUri === '' && $methods['GET'] => Router::getAll($postController),
            $requestUri === 'about' && $methods['GET'] => Router::getAll($aboutController),
            $requestUri === 'post/create' && ($methods['GET'] || $methods['POST']) => Router::post($postController),
            $requestUri === "post/$postId/edit" &&  ($methods['GET'] || $methods['POST'] || $methods['PATCH']) => Router::patch($postController, $postId),
            $requestUri === "post/$postId/delete" && ($methods['POST'] || $methods['DELETE']) => Router::delete($postController, $postId),
            $requestUri === "post/$postId" && $methods['GET'] => Router::getOne($postController, $postId)
        };
    } catch (\UnhandledMatchError $err) {
        throw new PageNotFoundException($err->getMessage());
    }
}