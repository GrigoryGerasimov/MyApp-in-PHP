<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions\controllers;

use function \MyApp\Core\utils\renderView;
use function MyApp\Core\utils\logg;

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
        logg([
            'issue_timestamp' => date('Y-m-d H:i:s'), 
            'issue_description' => $this->error->getMessage(), 
            'issue_location_file' => $this->error->getFile(),
            'issue_location_line' => $this->error->getLine(),
            'issue_trace' => $this->error->getTraceAsString()
        ], true);
    }
}