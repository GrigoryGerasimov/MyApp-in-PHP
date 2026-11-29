<?php


declare(strict_types=1);

namespace MyApp\App\core\exceptions;


error_reporting(E_ALL);

class GenericServerException extends AbstractCustomException
{
    public function __construct(string $message, int $code = 500)
    {
        parent::__construct($message, $code);
    }
}