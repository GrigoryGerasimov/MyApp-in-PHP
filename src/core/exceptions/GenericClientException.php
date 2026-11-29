<?php


declare(strict_types=1);

namespace MyApp\App\core\exceptions;


error_reporting(E_ALL);

class GenericClientException extends AbstractCustomException
{
    public function __construct(string $message, int $code = 400)
    {
        parent::__construct($message, $code);
    }
}