<?php

declare(strict_types=1);

namespace MyApp\App\models;

use MyApp\Core\exceptions\DataNotFound;
use MyApp\Core\exceptions\EmptyDataArrayException;
use MyApp\Core\exceptions\GenericServerException;
use MyApp\Core\exceptions\enums\PostsExceptionResponseEnum;
use MyApp\Db\DbQueryBuilder;
use MyApp\Db\enums\SortOrderEnum;
use function MyApp\Core\utils\logg;

class Post
{
    private DbQueryBuilder $dbQueryBuilder;
    private array $formFields;
    public array $fillable;
    
    public function __construct(DbQueryBuilder $dbQueryBuilder)
    {
        $this->dbQueryBuilder = $dbQueryBuilder;
        $this->fillable = ['title', 'author', 'content', 'slug'];
        $this->formFields = ['id', 'title', 'author', 'content', 'slug', 'url', 'avatar', 'created_at', 'modified_at'];
    }
    
    private function prepareQueryParams(string $actionType, array $queryData): array
    {
        $queryFields = $formValues = $postsCollection = [];
        $postId = '';
        extract($queryData, EXTR_OVERWRITE);
        foreach($this->formFields as $formField) {
            if (array_key_exists($formField, $postsCollection)) {
                if ($formField === 'id' && filter_var($formField, FILTER_VALIDATE_INT) !== false) {
                    $postsCollection[$formField] = (int) $postsCollection[$formField];
                }
                array_push($queryFields, $formField);
                array_push($formValues, $postsCollection[$formField]);
            }
        }
        if ($actionType === 'update') {
            array_push($formValues, $postId);
        }

        return [$queryFields, $formValues];
    }
    
    public function store(\PDO $connection, array $postsCollection): bool
    {
        if (!empty($postsCollection)) {
            list($queryFields, $formValues) = $this->prepareQueryParams('store', ['postsCollection' => $postsCollection]);
            $queryValues = mb_rtrim(string: str_repeat('?,', count($queryFields)), characters: ',', encoding: 'UTF-8');
            
            $stmt = $connection->prepare($this->dbQueryBuilder->insert($queryFields, $queryValues)->buildQuery());
            
            foreach($formValues as $formValueIndex => $formValue) {
                $stmt->bindValue($formValueIndex + 1, $formValue, is_int($formValue) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
            }
            
            if ($stmt->execute()) {
                return true;
            } else {
                throw new GenericServerException(PostsExceptionResponseEnum::POST_CREATION_FAILED->value);
            }
        } else {
            throw new EmptyDataArrayException(PostsExceptionResponseEnum::DATA_ARRAY_EMPTY->value, 400);
        }
    }
    
    public function findAll(\PDO $connection): array
    {
        $stmt = $connection->prepare($this->dbQueryBuilder->select('*')->orderBy('created_at', SortOrderEnum::DESC)->buildQuery());
        if ($stmt->execute()) {
            $result = $stmt->fetchAll();
            if (!$result) {
                throw new DataNotFound(PostsExceptionResponseEnum::POSTS_MISSING->value);
            }
            return $result;
        } else {
            throw new GenericServerException(PostsExceptionResponseEnum::SERVER_CONNECTION_ERROR->value);
        }
    }
    
    public function findOne(\PDO $connection, string $postId): array
    {
        $stmt = $connection->prepare($this->dbQueryBuilder->select('*')->where(['id'=>'?'])->buildQuery());
        $stmt->bindParam(1, $postId, \PDO::PARAM_STR);
        if ($stmt->execute()) {
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($result) {
                return $result;
            } else {
                throw new DataNotFound(PostsExceptionResponseEnum::postNotFound($postId));
            }
        } else {
            throw new GenericServerException(PostsExceptionResponseEnum::SERVER_CONNECTION_ERROR->value);
        }
    }
    
    public function update(\PDO $connection, string $postId, array $postsCollection): int|string
    {
        if (!empty($postsCollection)) {
            list($queryFields, $formValues) = $this->prepareQueryParams('update', ['postsCollection' => $postsCollection, 'postId' => $postId]);
            $queryValues = array_fill(0, count($queryFields), '?');
            
            $stmt = $connection->prepare($this->dbQueryBuilder->update(array_combine($queryFields, $queryValues))->where(['id' => '?'])->buildQuery());

            foreach($formValues as $formValueIndex => $formValue) {
                $stmt->bindValue($formValueIndex + 1, $formValue, is_int($formValue) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
            }
            
            if ($stmt->execute()) {
                return $postId;
            } else {
                throw new GenericServerException(PostsExceptionResponseEnum::postNotUpdated($postId));
            }
        } else {
            throw new EmptyDataArrayException(PostsExceptionResponseEnum::DATA_ARRAY_EMPTY->value, 400);
        }
    }
    
    public function delete(\PDO $connection, string $postId): int|string
    {
        $post = $this->findOne($connection, $postId);
        if ($post) {
            $stmt = $connection->prepare($this->dbQueryBuilder->delete()->where(['id' => '?'])->buildQuery());
            $stmt->bindParam(1, $postId, \PDO::PARAM_STR);
            if ($stmt->execute()) {
                return $postId;
            } else {
                throw new GenericServerException(PostsExceptionResponseEnum::postNotDeleted($postId));
            }
        }
    }
}