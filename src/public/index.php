<?php

declare(strict_types=1);

namespace MyApp\Web;

error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../vendor/autoload.php';

use MyApp\App\models\Post;
use function MyApp\Config\getDbConfig;
use MyApp\Controllers\PostController;
use MyApp\Core\exceptions\controllers\ExceptionController;
use MyApp\Core\validation\Validator;
use function MyApp\Core\validation\getValidationRules;
use MyApp\Db\DbConnector;
use MyApp\Db\DbQueryBuilder;
use MyApp\Db\PdoDsnBuilder;
use function MyApp\Http\getRoute;
use function MyApp\Core\utils\logg;

define('TPL', __DIR__ . '/../app/views/templates/');

$dsnBuilder = new PdoDsnBuilder();
$dsn = $dsnBuilder
    ->setDriver(getDbConfig()['driver'])
    ->setHost(getDbConfig()['host'])
    ->setPort(getDbConfig()['port'])
    ->setDbName(getDbConfig()['dbname'])
    ->setSslMode(getDbConfig()['sslmode'])
    ->buildDsn();

try {
    $matches = [];
    $connection = DbConnector::init($dsn, getDbConfig()['username'], getDbConfig()['password'], getDbConfig()['options'])::getConnection();
    $post = new Post(new DbQueryBuilder(dbName: 'posts'));
    $validationRules = getValidationRules();
    $validator = new Validator($validationRules, $post->fillable);
    $postController = new PostController($connection, $post, $validator);
    
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $requestUri = mb_trim(string: $path, characters: '/', encoding: 'UTF-8');
    $postId = preg_match('#^post/(\d+)#', $requestUri, $matches) ? $matches[1] : null;
    
    getRoute($postController, $requestUri, $postId);
} catch (\Throwable $err) {
    $_SESSION['failure'] = $err->getMessage();
    $errorController = new ExceptionController($err);
    $errorController->handle();
    $errorController->debug();
}