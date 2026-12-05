<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Core\exceptions\GenericClientException;

class Router extends AbstractRouter
{   
    static public function getAll(ControllerInterface $controller): void
    {
        $controller->showAll();
    }
    
    static public function getOne(ControllerInterface $controller, ?string $id): void
    {
        if (empty($id)) {
            throw new GenericClientException('Id obligatorio falta');
        }
        
        $controller->showById($id);
    }
    
    static public function post(ControllerInterface $controller): void
    {
        $controller->create();
    }
    
    static public function patch(ControllerInterface $controller, ?string $id): void
    {
        if (empty($id)) {
            throw new GenericClientException('Id obligatorio falta');
        }
        
        $controller->edit($id);
    }
    
    static public function delete(ControllerInterface $controller, ?string $id): void
    {
        if (empty($id)) {
            throw new GenericClientException('Id obligatorio falta');
        }
        
        $controller->destroy($id);
    }
}