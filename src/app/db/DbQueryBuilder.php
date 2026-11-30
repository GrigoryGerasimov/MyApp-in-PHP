<?php


declare(strict_types=1);

namespace MyApp\App\app\db;


use MyApp\App\app\db\interfaces\DbQueryBuilderInterface;


error_reporting(E_ALL);

class DbQueryBuilder implements DbQueryBuilderInterface
{    
    public const DESC = 'DESC';
    
    public const ASC = 'ASC';
    
    
    public function __construct(
        
        private string $query = '',
        
        private string $condition = '',
        
        private string $dbname = ''
        )
    {
        
    }
    
    private function combine(array $input, string $combinator, bool $quotes = false): string
    {
        $combination = '';
            
        foreach($input as $key => $value) {
            
            $combination .= $key . ' = ' . ($quotes ? "'$value'" : "$value") . " $combinator ";
            
        }
        
        return trim($combination, " $combinator ");
    }
    
    public function select(array|string $input, bool $quotes = false): self
    {
        if (strlen($this->query) > 0) {
            
            $this->query = '';
            
        }

        $input = arrToStr($input, $quotes);
        
        $this->query .= 'SELECT ' . $input . ' FROM ' . $this->dbname;

        return $this;
    }
    
    public function insert(array|string $input, array|string $data, bool $quotes = false): self
    {
        if (strlen($this->query) > 0) {
            
            $this->query = '';
            
        }
        
        $input = arrToStr($input, $quotes);
        
        $data = arrToStr($data, $quotes);
        
        $this->query .= 'INSERT INTO ' . $this->dbname . ' (' . $input . ') VALUES (' . $data . ')';
        
        return $this;
    }
    
    public function update(array $input, bool $quotes = false): self
    {
        if (strlen($this->query) > 0) {
            
            $this->query = '';
            
        }
        
        $combinationSet = $this->combine($input, ',', $quotes);
        
        $this->query .= 'UPDATE ' . $this->dbname . ' SET ' . $combinationSet;
        
        return $this;
    }
    
    public function delete(): self
    {
        if (strlen($this->query) > 0) {
            
            $this->query = '';
            
        }
        
        $this->query .= 'DELETE FROM ' . $this->dbname;
        
        return $this;
    }
    
    public function where(array $input, bool $quotes = false): self
    {
        if (strlen($this->condition) > 0) {
            
            $this->condition = '';
            
        }
        
        $this->condition .= ' WHERE ' . $this->combine($input, '', $quotes);
        
        return $this;
    }
    
    public function whereAnd(array $input, bool $quotes = false): self
    {
        if (strlen($this->condition) > 0) {
            
            $this->condition = '';
            
        }
        
        $this->condition .= ' WHERE ' . $this->combine($input, 'AND', $quotes);
        
        return $this;
    }
    
    public function whereOr(array $input, bool $quotes = false): self
    {
        if (strlen($this->condition) > 0) {
            
            $this->condition = '';
            
        }
        
        $this->condition .= ' WHERE ' . $this->combine($input, 'OR', $quotes);
        
        return $this;
    }
    
    public function whereIn(string $input, array $range): self
    {
        if (strlen($this->condition) > 0) {
            
            $this->condition = '';
            
        }
        
        $range = arrToStr($range);
        
        $this->condition .= ' WHERE ' . $input . ' IN (' . $range . ')';
        
        return $this;
    }
    
    public function whereBetween(string $input, mixed $rangeStart, mixed $rangeEnd): self
    {
        if (strlen($this->condition) > 0) {
            
            $this->condition = '';
            
        }
        
        $this->condition .= ' WHERE ' . $input . ' BETWEEN ' . $rangeStart . ' AND ' . $rangeEnd;
        
        return $this;
    }
    
    public function groupBy(string $input): self
    {
        if (strlen($this->condition) > 0) {
            
            $this->condition = '';
            
        }
        
        $this->condition .= ' GROUP BY ' . $input;
        
        return $this;
    }
    
    public function orderBy(string $input, string $flag = self::DESC): self
    {
        if (strlen($this->condition) > 0) {
            
            $this->condition = '';
            
        }
        
        $this->condition .= ' ORDER BY ' . $input . ' ' . $flag;
        
        return $this;
    }
    
    public function buildQuery(): string
    {
        return $this->query . $this->condition;
    }
}