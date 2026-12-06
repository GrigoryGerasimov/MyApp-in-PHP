<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Controllers\interfaces\IndexableInterface;

use function MyApp\Core\utils\renderView;

class AboutController implements IndexableInterface, ControllerInterface
{
    private \PDO $connection;
    
    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }
    
    public function index(): void
    {
        echo renderView('about.tpl.php', 200);
        exit();
    }
}