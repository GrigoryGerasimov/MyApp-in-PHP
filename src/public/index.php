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

define('TPL', __DIR__ . '/../app/views/templates/');

$dsnbuilder = new PdoDsnBuilder();
$dsn = $dsnbuilder
->setDriver(getDbConfig()['driver'])
->setHost(getDbConfig()['host'])
->setPort(getDbConfig()['port'])
->setDbName(getDbConfig()['dbname'])
->setSslMode(getDbConfig()['sslmode'])
->buildDsn();

try {
    $matches = [];
    $connection = DbConnector::init($dsn, getDbConfig()['username'], getDbConfig()['password'], getDbConfig()['options'])::getConnection();
    $post = new Post(new DbQueryBuilder(dbname: 'posts'));
    $validationrules = getValidationRules();
    $validator = new Validator($validationrules, $post->fillable);
    $postcontroller = new PostController($connection, $post, $validator);
    
    $requesturi = mb_trim(string: parse_url($_SERVER['REQUEST_URI'])['path'], characters: '/', encoding: 'UTF-8');
    $postid = preg_match('#^post/(\d+)#', $requesturi, $matches) ? $matches[1] : null;
    
    getRoute($postcontroller, $requesturi, $postid);
} catch (\Throwable $err) {
    $errorcontroller = new ExceptionController($err);
    $errorcontroller->handle();
    $errorcontroller->debug();
}