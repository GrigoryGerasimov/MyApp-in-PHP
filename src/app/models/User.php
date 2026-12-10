<?php

declare(strict_types=1);

namespace MyApp\App\models;

use MyApp\Core\exceptions\DataNotFoundException;
use MyApp\Core\exceptions\EmptyDataArrayException;
use MyApp\Core\exceptions\GenericServerException;
use MyApp\Core\exceptions\enums\UsersExceptionResponseEnum;
use MyApp\Db\DbQueryBuilder;
use MyApp\Db\enums\SortOrderEnum;
use MyApp\App\models\interfaces\ModelInterface;
use MyApp\App\models\interfaces\StorableInterface;
use MyApp\App\models\interfaces\AllFindableInterface;
use MyApp\App\models\interfaces\OneFindableInterface;
use MyApp\App\models\interfaces\UpdatableInterface;
use MyApp\App\models\interfaces\DeletableInterface;

class User implements 
    AllFindableInterface, 
    DeletableInterface,
    ModelInterface, 
    OneFindableInterface, 
    StorableInterface,
    UpdatableInterface
{
    private DbQueryBuilder $dbQueryBuilder;
    private array $formFields;
    public array $fillable;
    
    public function __construct(DbQueryBuilder $dbQueryBuilder)
    {
        $this->dbQueryBuilder = $dbQueryBuilder;
        $this->fillable = ['role', 'username', 'password', 'password_repeat', 'firstname', 'lastname', 'email', 'phone', 'birthdate'];
        $this->formFields = ['id', 'username', 'password', 'firstname', 'secondname', 'lastname', 'second_lastname', 'email', 'phone', 'gender', 'birthdate', 'role'];
    }
    
    private function prepareQueryParams(string $actionType, array $queryData): array
    {
        $queryFields = $formValues = $usersCollection = [];
        $userId = '';
        extract($queryData, EXTR_OVERWRITE);
        foreach($this->formFields as $formField) {
            if (array_key_exists($formField, $usersCollection)) {
                if ($formField === 'id' && filter_var($formField, FILTER_VALIDATE_INT) !== false) {
                    $usersCollection[$formField] = (int) $usersCollection[$formField];
                }
                if ($formField === 'password') {
                    $usersCollection[$formField] = password_hash($usersCollection[$formField], PASSWORD_BCRYPT, ['cost' => 13]);
                }
                if ($formField === 'password_repeat') {
                    unset($usersCollection[$formField]);
                }
                array_push($queryFields, $formField);
                array_push($formValues, $usersCollection[$formField]);
            }
        }
        if ($actionType === 'update') {
            array_push($formValues, $userId);
        }
        return [$queryFields, $formValues];
    }
    
    public function store(\PDO $connection, array $usersCollection): string
    {
        if (!empty($usersCollection)) {
            list($queryFields, $formValues) = $this->prepareQueryParams('store', ['usersCollection' => $usersCollection]);
            $queryValues = mb_rtrim(string: str_repeat('?,', count($queryFields)), characters: ',', encoding: 'UTF-8');
            
            $stmt = $connection->prepare($this->dbQueryBuilder->insert($queryFields, $queryValues)->buildQuery());
            
            foreach($formValues as $formValueIndex => $formValue) {
                $stmt->bindValue($formValueIndex + 1, $formValue, is_int($formValue) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
            }
            
            if ($stmt->execute()) {
                return $usersCollection['username'];
            } else {
                throw new GenericServerException(UsersExceptionResponseEnum::userNotCreated());
            }
        } else {
            throw new EmptyDataArrayException(UsersExceptionResponseEnum::DATA_ARRAY_EMPTY->value, 400);
        }
    }
    
    public function findAll(\PDO $connection): array
    {
        $stmt = $connection->prepare($this->dbQueryBuilder->select('*')->orderBy('username', SortOrderEnum::DESC)->buildQuery());
        if ($stmt->execute()) {
            $result = $stmt->fetchAll();
            if (!$result) {
                throw new DataNotFoundException(UsersExceptionResponseEnum::USERS_MISSING->value);
            }
            return $result;
        } else {
            throw new GenericServerException(UsersExceptionResponseEnum::SERVER_CONNECTION_ERROR->value);
        }
    }
    
    public function findOne(\PDO $connection, string $userName): array
    {
        $stmt = $connection->prepare($this->dbQueryBuilder->select('*')->where(['username'=>'?'])->buildQuery());
        $stmt->bindParam(1, $userName, \PDO::PARAM_STR);
        if ($stmt->execute()) {
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($result) {
                return $result;
            } else {
                throw new DataNotFoundException(UsersExceptionResponseEnum::userNotFound());
            }
        } else {
            throw new GenericServerException(UsersExceptionResponseEnum::SERVER_CONNECTION_ERROR->value);
        }
    }
    
    public function update(\PDO $connection, string $userId, array $usersCollection): int|string
    {
        if (!empty($usersCollection)) {
            list($queryFields, $formValues) = $this->prepareQueryParams('update', ['usersCollection' => $usersCollection, 'userId' => $userId]);
            $queryValues = array_fill(0, count($queryFields), '?');
            
            $stmt = $connection->prepare($this->dbQueryBuilder->update(array_combine($queryFields, $queryValues))->where(['id' => '?'])->buildQuery());
            
            foreach($formValues as $formValueIndex => $formValue) {
                $stmt->bindValue($formValueIndex + 1, $formValue, is_int($formValue) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
            }
            
            if ($stmt->execute()) {
                return $userId;
            } else {
                throw new GenericServerException(UsersExceptionResponseEnum::userNotUpdated());
            }
        } else {
            throw new EmptyDataArrayException(UsersExceptionResponseEnum::DATA_ARRAY_EMPTY->value, 400);
        }
    }
    
    public function delete(\PDO $connection, string $userId): int|string
    {
        $post = $this->findOne($connection, $userId);
        if ($post) {
            $stmt = $connection->prepare($this->dbQueryBuilder->delete()->where(['id' => '?'])->buildQuery());
            $stmt->bindParam(1, $userId, \PDO::PARAM_STR);
            if ($stmt->execute()) {
                return $userId;
            } else {
                throw new GenericServerException(UsersExceptionResponseEnum::userNotDeleted());
            }
        }
    }
}