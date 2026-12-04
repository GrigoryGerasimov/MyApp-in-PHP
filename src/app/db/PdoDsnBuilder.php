<?php

declare(strict_types=1);

namespace MyApp\Db;

final class PdoDsnBuilder
{
    private string $driver = '';
    private string $host = '';
    private string $port = '';
    private string $dbname = '';
    private string $sslmode = '';
    private string $charset = '';
    
    public function setDriver(string $driver): self
    {
        $this->driver = trim($driver);
        
        return $this;
    }
    
    public function setHost(string $host): self
    {
        $this->host = trim($host);
        
        return $this;
    }
    
    public function setPort(string $port): self
    {
        $this->port = trim($port);
        
        return $this;
    }
    
    public function setDbName(string $dbname): self
    {
        $this->dbname = mb_trim(string: $dbname, encoding: 'UTF-8');
        
        return $this;
    }
    
    public function setSslMode(string $sslmode): self
    {
        $this->sslmode = trim($sslmode);
        
        return $this;
    }
    
    public function buildDsn(): string
    {
        return "{$this->driver}:host={$this->host};port={$this->port};dbname={$this->dbname};sslmode={$this->sslmode}";
    }
}