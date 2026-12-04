<?php

declare(strict_types=1);

namespace MyApp\Db;

use function MyApp\Core\utils\arrToStr;
use MyApp\Db\enums\SortOrderEnum;
use MyApp\Db\interfaces\DbQueryBuilderInterface;

class DbQueryBuilder implements DbQueryBuilderInterface
{    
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
        
        return mb_trim(string: $combination, characters: " $combinator ", encoding: 'UTF-8');
    }
    
    public function select(array|string $input, bool $quotes = false): self
    {
        if (mb_strlen(string: $this->query, encoding: 'UTF-8') > 0) {
            $this->query = '';
        }
        $input = arrToStr($input, $quotes);
        
        $this->query .= 'SELECT ' . $input . ' FROM ' . $this->dbname;

        return $this;
    }
    
    public function insert(array|string $input, array|string $data, bool $quotes = false): self
    {
        if (mb_strlen(string: $this->query, encoding: 'UTF-8') > 0) {
            $this->query = '';
        }
        $input = arrToStr($input, $quotes);
        $data = arrToStr($data, $quotes);
        
        $this->query .= 'INSERT INTO ' . $this->dbname . ' (' . $input . ') VALUES (' . $data . ')';
        
        return $this;
    }
    
    public function update(array $input, bool $quotes = false): self
    {
        if (mb_strlen(string: $this->query, encoding: 'UTF-8') > 0) {
            $this->query = '';
        }
        $combinationset = $this->combine($input, ',', $quotes);
        
        $this->query .= 'UPDATE ' . $this->dbname . ' SET ' . $combinationset;
        
        return $this;
    }
    
    public function delete(): self
    {
        if (mb_strlen(string: $this->query, encoding: 'UTF-8') > 0) {
            $this->query = '';
        }
        
        $this->query .= 'DELETE FROM ' . $this->dbname;
        
        return $this;
    }
    
    public function where(array $input, bool $quotes = false): self
    {
        if (mb_strlen(string: $this->condition, encoding: 'UTF-8') > 0) {
            $this->condition = '';
        }
        
        $this->condition .= ' WHERE ' . $this->combine($input, '', $quotes);
        
        return $this;
    }
    
    public function whereAnd(array $input, bool $quotes = false): self
    {
        if (mb_strlen(string: $this->condition, encoding: 'UTF-8') > 0) {
            $this->condition = '';
        }
        
        $this->condition .= ' WHERE ' . $this->combine($input, 'AND', $quotes);
        
        return $this;
    }
    
    public function whereOr(array $input, bool $quotes = false): self
    {
        if (mb_strlen(string: $this->condition, encoding: 'UTF-8') > 0) {
            $this->condition = '';
        }
        
        $this->condition .= ' WHERE ' . $this->combine($input, 'OR', $quotes);
        
        return $this;
    }
    
    public function whereIn(string $input, array $range): self
    {
        if (mb_strlen(string: $this->condition, encoding: 'UTF-8') > 0) {
            $this->condition = '';
        }
        $range = arrToStr($range);
        
        $this->condition .= ' WHERE ' . $input . ' IN (' . $range . ')';
        
        return $this;
    }
    
    public function whereBetween(string $input, mixed $rangeStart, mixed $rangeEnd): self
    {
        if (mb_strlen(string: $this->condition, encoding: 'UTF-8') > 0) {
            $this->condition = '';
        }
        
        $this->condition .= ' WHERE ' . $input . ' BETWEEN ' . $rangeStart . ' AND ' . $rangeEnd;
        
        return $this;
    }
    
    public function groupBy(string $input): self
    {
        if (mb_strlen(string: $this->condition, encoding: 'UTF-8') > 0) {
            $this->condition = '';
        }
        
        $this->condition .= ' GROUP BY ' . $input;
        
        return $this;
    }
    
    public function orderBy(string $input, SortOrderEnum $flag = SortOrderEnum::DESC): self
    {
        if (mb_strlen(string: $this->condition, encoding: 'UTF-8') > 0) {
            $this->condition = '';
        }
        
        $this->condition .= ' ORDER BY ' . $input . ' ' . $flag->value;
        
        return $this;
    }
    
    public function buildQuery(): string
    {
        $sqlquery = $this->query . $this->condition;
        $this->query = '';
        $this->condition = '';
        
        return trim($sqlquery);
    }
}