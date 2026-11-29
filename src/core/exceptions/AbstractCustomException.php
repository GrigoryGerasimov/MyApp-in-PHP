<?php


declare(strict_types=1);

namespace MyApp\App\core\exceptions;


use MyApp\App\core\exceptions\interfaces\CustomExceptionInterface;


error_reporting(E_ALL);

abstract class AbstractCustomException extends \Exception implements CustomExceptionInterface
{
    public function __construct(string $message, int $code)
    {
        parent::__construct($message, $code);
    }
    
    public function informUser(): never
    {
        http_response_code($this->code);
        
        exit($this->getMessage());
    }
}