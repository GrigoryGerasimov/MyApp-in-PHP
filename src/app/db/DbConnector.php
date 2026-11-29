<?php


declare(strict_types=1);

namespace MyApp\App\app\db;


use MyApp\App\core\exceptions\GenericServerException;


error_reporting(E_ALL);

final class DbConnector
{
    private static \PDO $connection;
    private static $instance;
    
    private function __construct(array $data)
    {
        try {
            
            if (!empty($data)) {
                
                list($dsn, $username, $password, $options) = $data;
                
                static::$connection = new \PDO($dsn, $username, $password, $options);
            
            }
        
        } catch (\PDOException $err) {
            
            throw new GenericServerException($err->getMessage());
            
        }
        
    }
    
    final static function init(...$args): self
    {
        
        if (!isset(static::$instance)) {
            
            static::$instance = new static($args);
        }
        
        return static::$instance;
        
    }
    
    final static function getConnection(): \PDO
    {
        return static::$connection;
    }
    
    private function __clone()
    {
        
    }
    
    final public function __wakeup()
    {
        
    }
}