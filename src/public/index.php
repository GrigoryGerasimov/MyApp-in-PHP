<?php

declare(strict_types=1);

namespace MyApp\Web;

error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../vendor/autoload.php';

use MyApp\Core\exceptions\controllers\ExceptionController;

use function MyApp\Http\getRoutes;

define('TPL', __DIR__ . '/../app/views/templates/');
define('WEB', __DIR__ . '/upload/');

try {
    getRoutes();
} catch (\Throwable $err) {
    $_SESSION['failure'] = $err->getMessage();
    $errorController = new ExceptionController($err);
    $errorController->handle();
    $errorController->debug();
}