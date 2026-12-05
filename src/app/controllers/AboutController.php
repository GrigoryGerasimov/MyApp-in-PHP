<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\Controllers\interfaces\AllShowableInterface;
use MyApp\Controllers\interfaces\ControllerInterface;
use function MyApp\Core\utils\renderView;

class AboutController implements AllShowableInterface, ControllerInterface
{
    private \PDO $connection;
    
    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }
    
    public function showAll(): void
    {
        echo renderView('about.tpl.php', 200);
        exit();
    }
}