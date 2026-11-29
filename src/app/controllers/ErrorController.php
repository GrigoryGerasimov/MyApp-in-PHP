<?php


declare(strict_types=1);

namespace MyApp\App\app\controllers;


error_reporting(E_ALL);

final class ErrorController
{
    public function handle(int $errorCode): void
    {
        require_once VIEWS."/templates/errors/$errorCode.tpl.php";
    }
}