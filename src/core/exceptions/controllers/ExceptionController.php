<?php

declare(strict_types=1);

namespace MyApp\App\core\exceptions\controllers;

final class ExceptionController
{
    public function __construct(
        private \Throwable $error
        )
    {
        $this->error = $error;
    }
    
    public function handle(): void
    {
        echo renderView('error.tpl.php', $this->error->getCode(), ['error' => $this->error]);
        exit();
    }
    
    public function debug(): void
    {
        logg($this->error->getMessage());
    }
}