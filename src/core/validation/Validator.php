<?php

declare(strict_types=1);

namespace MyApp\Core\validation;

use MyApp\Core\exceptions\DataNotFoundException;
use MyApp\Core\exceptions\GenericServerException;
use MyApp\Db\DbQueryBuilder;

use function MyApp\Core\utils\truncateNumber;
use function MyApp\Core\utils\logg;

class Validator
{
    private array $rules;
    private array $data;
    private array $fillable;
    private \PDO $connection;
    private DbQueryBuilder $dbQueryBuilder;
    private array $errors = [];
    private const YEAR_IN_SECONDS = 3.154e+7;
    
    public function __construct(array $rules, array $fillable, mixed ...$args)
    {
        $this->rules = $rules;
        $this->fillable = $fillable;
        if (!empty($args)) {
            list($this->connection, $this->dbQueryBuilder) = $args;
        }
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
                if ($dataKey === 'url' && !empty($dataValue)) {
                    $this->rules[$dataKey]['uri'] = FILTER_VALIDATE_URL;
                }
                if ($dataKey === 'password_repeat') {
                    $this->rules[$dataKey]['checkPasswords'] = $this->data['password'];
                }
                if (!empty($this->rules) && array_key_exists($dataKey, $this->rules)) {
                    if (in_array($dataKey, $this->fillable, true) && !array_key_exists('required', $this->rules[$dataKey])) {
                        $this->rules[$dataKey]['required'] = true;
                    }
                    $this->checkErrors($dataValue, $dataKey, $this->rules[$dataKey]);
                }
            }
        } else throw new DataNotFoundException('no hay datos para validar');
        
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
    
    private function uri(string $value, int $filterValidateFlag): bool
    {
        $sanitizedUrl = filter_var($value, FILTER_SANITIZE_URL);
        return filter_var($sanitizedUrl, $filterValidateFlag, FILTER_FLAG_PATH_REQUIRED) !== false;
    }
    
    private function email(string $value, int $filterValidateFlag): bool
    {
        $sanitizedEmail = filter_var($value, FILTER_SANITIZE_EMAIL);
        return filter_var($sanitizedEmail, $filterValidateFlag) !== false;
    }
    
    private function unique(string $value, string $dbColumn): bool
    {
        if (!isset($this->connection) || !isset($this->dbQueryBuilder)) {
            throw new GenericServerException('surgieron problemas de conexión');
        }
        $stmt = $this->connection->prepare($this->dbQueryBuilder->select($dbColumn)->buildQuery());
        if ($stmt->execute()) {
            $result = $stmt->fetchAll(\PDO::FETCH_COLUMN);
            return !in_array($value, $result);
        }
    }
    
    private function pattern(string $value, string $pattern): bool
    {
        return preg_match($pattern, $value) === 1;
    }
    
    private function checkPasswords(string $passwordCheck, string $password): bool
    {
        return $passwordCheck === $password;
    }
    
    private function age(mixed $value, int $valMin): bool
    {
        return truncateNumber(((new \DateTime(date('Y-m-d')))->getTimestamp() - (new \DateTime($value))->getTimestamp()) /  self::YEAR_IN_SECONDS) >= $valMin;
    }
    
    private function ext(array $value, string $valExt): bool
    {
        $valExtArr = explode('|', $valExt);
        return in_array($value['ext'], $valExtArr);
    }
    
    private function type(array $value, array $valTypes): bool
    {
        return in_array($value['type'], $valTypes);
    }
    
    private function size(array $value, int $valSize): bool
    {
        return $value['size'] <= $valSize;
    }
}