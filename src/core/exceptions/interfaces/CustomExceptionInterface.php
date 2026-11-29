<?php


declare(strict_types=1);

namespace MyApp\App\core\exceptions\interfaces;


error_reporting(E_ALL);

interface CustomExceptionInterface
{
    public function informUser(): never;
}