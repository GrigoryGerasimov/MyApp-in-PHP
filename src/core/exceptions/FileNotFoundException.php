<?php


declare(strict_types=1);

namespace MyApp\App\core\exceptions;


error_reporting(E_ALL);

class FileNotFoundException extends AbstractCustomException
{
    public function __construct(string $message, int $code = 404)
    {
        parent::__construct($message, $code);
    }
}