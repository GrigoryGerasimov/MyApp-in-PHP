<?php

declare(strict_types=1);

error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use MyApp\App\app\db\DbQueryBuilder;
use MyApp\App\app\db\PdoDsnBuilder;
use MyApp\App\app\db\DbConnector;
use MyApp\App\app\models\Post;
use MyApp\App\app\controllers\PostController;
use MyApp\App\core\exceptions\controllers\ExceptionController;
use MyApp\App\core\validation\Validator;


require_once __DIR__ . '/../config/config.php';
require_once ROOT . '/../vendor/autoload.php';
require_once HTTP . '/routes.php';
require_once CONFIG . '/db-config.php';
require_once CORE . '/utils/logg.php';
require_once CORE . '/utils/str_normalize.php';
require_once CORE . '/utils/arrToStr.php';
require_once CORE . '/utils/protectData.php';
require_once CORE . '/utils/getFormValue.php';
require_once CORE . '/validation/getValidationRules.php';
require_once CORE . '/validation/getErrorNotifications.php';
require_once CORE . '/utils/showErrorBlock.php';
require_once CORE . '/utils/isFieldPresent.php';
require_once CORE . '/utils/renderView.php';
require_once CORE . '/utils/isValidHttpResponseCode.php';

$dsnBuilder = new PdoDsnBuilder();
$dsn = $dsnBuilder
->setDriver($dbConfig['driver'])
->setHost($dbConfig['host'])
->setPort($dbConfig['port'])
->setDbName($dbConfig['dbname'])
->setSslMode($dbConfig['sslmode'])
->buildDsn();

try {
    $connection = DbConnector::init($dsn, $dbConfig['username'], $dbConfig['password'], $dbConfig['options'])::getConnection();
    $post = new Post(new DbQueryBuilder(dbname: 'posts'));
    $validationRules = getValidationRules();
    $validator = new Validator($validationRules, $post->fillable);
    $postController = new PostController($connection, $post, $validator);
    
    $requestUri = trim(parse_url($_SERVER['REQUEST_URI'])['path'], '/');
    $postId = preg_match('#^post/(\d+)#', $requestUri, $matches) ? $matches[1] : null;
    
    getRoute($postController, $requestUri, $postId);
} catch (\Throwable $err) {
    $errorController = new ExceptionController($err);
    $errorController->handle();
    $errorController->debug();
}