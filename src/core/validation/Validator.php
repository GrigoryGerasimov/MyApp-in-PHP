<?php

declare(strict_types=1);

namespace MyApp\Core\validation;

use MyApp\Core\exceptions\DataNotFound;

class Validator
{
    private array $rules;
    private array $data;
    private array $fillable;
    private array $errors = [];
    
    public function __construct(array $rules, array $fillable)
    {
        $this->rules = $rules;
        $this->fillable = $fillable;
    }
    
    public function setData(array $data)
    {
        $this->data = $data;
        $this->errors = [];
        
        return $this;
    }
    
    public function handle()
    {
        if (isset($this->data)) {
            foreach($this->data as $dataKey => $dataValue) {
                if (($dataKey === 'url' || $dataKey === 'avatar') && !empty($dataValue)) {
                    $this->rules[$dataKey]['uri'] = true;
                }
                if (!empty($this->rules) && array_key_exists($dataKey, $this->rules)) {
                    if (in_array($dataKey, $this->fillable, true) && !array_key_exists('required', $this->rules[$dataKey])) {
                        $this->rules[$dataKey]['required'] = true;
                    }
                    $this->checkErrors($dataValue, $dataKey, $this->rules[$dataKey]);
                }
            }
        } else throw new DataNotFound('No hay datos para validar');
        
    }
    
    public function hasErrors(): bool
    {
        return isset($this->errors) && !empty($this->errors);
    }
    
    public function getErrors()
    {
        return $this->errors;
    }
    
    private function checkErrors(mixed $value, string $key, array $ruleSet)
    {
        array_walk($ruleSet, function ($ruleSetValue, $ruleSetKey) use ($key, $value) { 
            $checked = call_user_func(array($this, $ruleSetKey), $value, $ruleSetValue);
            if (!$checked) {
                $this->errors[$key] = !isset($this->errors[$key]) ? [$ruleSetKey] : [...$this->errors[$key], $ruleSetKey];
            }
        });
    }
    
    private function required(string $value, bool $isRequired): bool
    {
        return ($isRequired && !empty($value));
    }
    
    private function min(string $value, int $valMin): bool
    {
        return mb_strlen(string: $value, encoding: 'UTF-8') >= $valMin;
    }
    
    private function max(string $value, int $valMax): bool
    {
        return mb_strlen(string: $value, encoding: 'UTF-8') <= $valMax;
    }
    
    private function uri(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_URL, FILTER_FLAG_PATH_REQUIRED) !== false;
    }
}