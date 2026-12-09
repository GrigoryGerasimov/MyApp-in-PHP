<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Controllers\interfaces\RetrievableInterface;
use MyApp\Controllers\interfaces\GettableInterface;
use MyApp\App\models\Role;

class RoleController implements 
    ControllerInterface,
    RetrievableInterface,
    GettableInterface
{
    private \PDO $connection;
    private Role $role;
    
    public function __construct(\PDO $connection, Role $role)
    {
        $this->connection = $connection;
        $this->role = $role;
    }
    
    public function retrieve(): ?array
    {
        return $this->role->findAll($this->connection);
    }
    
    public function get(string|int $id): ?array
    {
        return $this->role->findOne($this->connection, $id);
    }
}