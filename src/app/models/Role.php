<?php

declare(strict_types=1);

namespace MyApp\App\models;

use MyApp\Core\exceptions\DataNotFoundException;
use MyApp\Core\exceptions\GenericServerException;
use MyApp\Core\exceptions\enums\RolesExceptionResponseEnum;
use MyApp\Db\DbQueryBuilder;
use MyApp\Db\enums\SortOrderEnum;
use MyApp\App\models\interfaces\ModelInterface;
use MyApp\App\models\interfaces\AllFindableInterface;
use MyApp\App\models\interfaces\OneFindableInterface;

class Role implements 
    AllFindableInterface, 
    ModelInterface, 
    OneFindableInterface
{
    private DbQueryBuilder $dbQueryBuilder;
    private array $formFields;
    public array $fillable;
    
    public function __construct(DbQueryBuilder $dbQueryBuilder)
    {
        $this->dbQueryBuilder = $dbQueryBuilder;
        $this->fillable = ['id', 'title'];
        $this->formFields = ['id', 'title'];
    }
    
    public function findAll(\PDO $connection): array
    {
        $stmt = $connection->prepare($this->dbQueryBuilder->select('*')->orderBy('title', SortOrderEnum::DESC)->buildQuery());
        if ($stmt->execute()) {
            $result = $stmt->fetchAll();
            if (!$result) {
                throw new DataNotFoundException(RolesExceptionResponseEnum::ROLES_MISSING->value);
            }
            return $result;
        } else {
            throw new GenericServerException(RolesExceptionResponseEnum::SERVER_CONNECTION_ERROR->value);
        }
    }
    
    public function findOne(\PDO $connection, string|int $userRoleId): array
    {
        $stmt = $connection->prepare($this->dbQueryBuilder->select('*')->where(['id'=>'?'])->buildQuery());
        $stmt->bindParam(1, $userRoleId, \PDO::PARAM_INT);
        if ($stmt->execute()) {
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($result) {
                return $result;
            } else {
                throw new DataNotFoundException(RolesExceptionResponseEnum::roleNotFound());
            }
        } else {
            throw new GenericServerException(RolesExceptionResponseEnum::SERVER_CONNECTION_ERROR->value);
        }
    }
}