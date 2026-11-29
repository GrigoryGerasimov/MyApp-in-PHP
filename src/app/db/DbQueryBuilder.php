<?php


declare(strict_types=1);

namespace MyApp\App\app\db;


use MyApp\App\app\db\interfaces\DbQueryBuilderInterface;


error_reporting(E_ALL);

class DbQueryBuilder implements DbQueryBuilderInterface
{    
    public function __construct(
        
        private string $query = '',
        
        private string $condition = '',
        
        private string $dbname = ''
        
        )
    {
        
    }
    
    private function combine(array $input, string $combinator): string
    {
        $combination = '';
            
        foreach($input as $key => $value) {
            
            $combination .= $key . ' = ' . "'$value'" . " $combinator ";
            
        }
        
        return trim($combination, " $combinator ");
    }
    
    public function select(array|string $input): self
    {
        $input = arrToStr($input);
        
        $this->query .= 'SELECT ' . $input . ' FROM ' . $this->dbname;

        return $this;
    }
    
    public function insert(array|string $input, array|string $data): self
    {
        $input = arrToStr($input);
        
        $data = arrToStr($data);
        
        $this->query .= 'INSERT INTO ' . $this->dbname . ' (' . $input . ') VALUES (' . $data . ')';
        
        return $this;
    }
    
    public function update(array $input): self
    {
        $combinationSet = $this->combine($input);
        
        $this->query .= 'UPDATE ' . $this->dbname . ' SET ' . $combinationSet;
        
        return $this;
    }
    
    public function delete(): self
    {
        $this->query .= 'DELETE FROM ' . $this->dbname;
        
        return $this;
    }
    
    public function where(array $input): self
    {
        $this->condition .= ' WHERE ' . $this->combine($input, '');
        
        return $this;
    }
    
    public function whereAnd(array $input): self
    {
        $this->condition .= ' WHERE ' . $this->combine($input, 'AND');
        
        return $this;
    }
    
    public function whereOr(array $input): self
    {
        $this->condition .= ' WHERE ' . $this->combine($input, 'OR');
        
        return $this;
    }
    
    public function whereIn(string $input, array $range): self
    {
        $range = arrToStr($range);
        
        $this->condition .= ' WHERE ' . $input . ' IN (' . $range . ')';
        
        return $this;
    }
    
    public function whereBetween(string $input, mixed $rangeStart, mixed $rangeEnd): self
    {
        $this->condition .= ' WHERE ' . $input . ' BETWEEN ' . $rangeStart . ' AND ' . $rangeEnd;
        
        return $this;
    }
    
    public function groupBy(string $input): self
    {
        $this->condition .= ' GROUP BY ' . $input;
        
        return $this;
    }
    
    public function orderBy(string $input, string $flag = 'DESC'): self
    {
        $this->condition .= ' ORDER BY ' . $input . ' ' . $flag;
        
        return $this;
    }
    
    public function buildQuery(): string
    {
        return $this->query . $this->condition;
    }
}