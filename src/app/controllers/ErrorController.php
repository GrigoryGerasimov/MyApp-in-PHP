<?php


declare(strict_types=1);

namespace MyApp\App\app\controllers;


error_reporting(E_ALL);

final class ErrorController
{
    private $error;
    
    public function __construct(\Throwable $error)
    {
        $this->error = $error;
    }
    
    public function handle(): void
    {
        require_once VIEWS."/templates/errors/error.tpl.php";
        
    }
    
    public function debug(): void
    {
        logg($this->error->getMessage());
    }
}