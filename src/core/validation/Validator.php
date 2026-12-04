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
            foreach($this->data as $datakey => $datavalue) {
                if (($datakey === 'url' || $datakey === 'avatar') && !empty($datavalue)) {
                    $this->rules[$datakey]['uri'] = true;
                }
                if (!empty($this->rules) && array_key_exists($datakey, $this->rules)) {
                    if (in_array($datakey, $this->fillable, true) && !array_key_exists('required', $this->rules[$datakey])) {
                        $this->rules[$datakey]['required'] = true;
                    }
                    $this->checkErrors($datavalue, $datakey, $this->rules[$datakey]);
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
    
    private function checkErrors(mixed $value, string $key, array $ruleset)
    {
        array_walk($ruleset, function ($rulesetvalue, $rulesetkey) use ($key, $value) { 
            $checked = call_user_func(array($this, $rulesetkey), $value, $rulesetvalue);
            if (!$checked) {
                $this->errors[$key] = !isset($this->errors[$key]) ? [$rulesetkey] : [...$this->errors[$key], $rulesetkey];
            }
        });
    }
    
    private function required(string $value, bool $isrequired): bool
    {
        return ($isrequired && !empty($value));
    }
    
    private function min(string $value, int $valmin): bool
    {
        return mb_strlen(string: $value, encoding: 'UTF-8') >= $valmin;
    }
    
    private function max(string $value, int $valmax): bool
    {
        return mb_strlen(string: $value, encoding: 'UTF-8') <= $valmax;
    }
    
    private function uri(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_URL, FILTER_FLAG_PATH_REQUIRED) !== false;
    }
}