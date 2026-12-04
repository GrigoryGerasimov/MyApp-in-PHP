<?php

declare(strict_types=1);

namespace MyApp\App\models;

use MyApp\Core\exceptions\DataNotFound;
use MyApp\Core\exceptions\EmptyDataArrayException;
use MyApp\Core\exceptions\GenericServerException;
use MyApp\Core\exceptions\enums\ExceptionResponseEnum;
use MyApp\Db\DbQueryBuilder;
use MyApp\Db\enums\SortOrderEnum;

class Post
{
    private DbQueryBuilder $dbquerybuilder;
    private array $formfields;
    public array $fillable;
    
    public function __construct(DbQueryBuilder $dbquerybuilder)
    {
        $this->dbquerybuilder = $dbquerybuilder;
        $this->fillable = ['title', 'author', 'content', 'slug'];
        $this->formfields = ['id', 'title', 'author', 'content', 'slug', 'url', 'avatar', 'created_at', 'modified_at'];
    }
    
    private function prepareQueryParams(string $actiontype, mixed ...$args): array
    {
        $queryfields = [];
        $formvalues = [];
        list($postscollection, $postid) = $args;
        foreach($this->formfields as $formfield) {
            if (array_key_exists($formfield, $postscollection) && !empty($formfield)) {
                if ($formfield === 'id' && !is_integer($formfield)) {
                    $postscollection[$formfield] = intval($postscollection[$formfield]);
                }
                array_push($queryfields, $formfield);
                array_push($formvalues, $postscollection[$formfield]);
            }
        }
        if ($actiontype === 'update') {
            array_push($formvalues, $postid);
        }

        return [$queryfields, $formvalues];
    }
    
    public function store(\PDO $connection, array $postscollection)
    {
        if (!empty($postscollection)) {
            list($queryfields, $formvalues) = $this->prepareQueryParams('store', $postscollection);
            $queryvalues = mb_rtrim(string: str_repeat('?,', count($queryfields)), characters: ',', encoding: 'UTF-8');
            
            $stmt = $connection->prepare($this->dbquerybuilder->insert($queryfields, $queryvalues)->buildQuery());
            
            foreach($formvalues as $formvalueindex => $formvalue) {
                $stmt->bindValue($formvalueindex + 1, $formvalue, is_integer($formvalue) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
            }
            
            if ($stmt->execute()) {
                return true;
            } else {
                throw new GenericServerException(ExceptionResponseEnum::POST_CREATION_FAILED);
            }
        } else {
            throw new EmptyDataArrayException(ExceptionResponseEnum::DATA_ARRAY_EMPTY, 400);
        }
    }
    
    public function findAll(\PDO $connection)
    {
        $stmt = $connection->prepare($this->dbquerybuilder->select('*')->orderBy('created_at', SortOrderEnum::ASC)->buildQuery());
        if ($stmt->execute()) {
            $result = $stmt->fetchAll();
            if (!$result) {
                throw new DataNotFound(ExceptionResponseEnum::POSTS_MISSING);
            }
            return $result;
        } else {
            throw new GenericServerException(ExceptionResponseEnum::SERVER_CONNECTION_ERROR);
        }
    }
    
    public function findOne(\PDO $connection, string $postid)
    {
        $stmt = $connection->prepare($this->dbquerybuilder->select('*')->where(['id'=>'?'])->buildQuery());
        $stmt->bindParam(1, $postid, \PDO::PARAM_STR);
        if ($stmt->execute()) {
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($result) {
                return $result;
            } else {
                throw new DataNotFound(ExceptionResponseEnum::postNotFound($postid));
            }
        } else {
            throw new GenericServerException(ExceptionResponseEnum::SERVER_CONNECTION_ERROR);
        }
    }
    
    public function update(\PDO $connection, string $postid, array $postscollection)
    {
        if (!empty($postscollection)) {
            list($queryfields, $formvalues) = $this->prepareQueryParams('update', $postscollection, $postid);
            $queryvalues = array_fill(0, count($queryfields), '?');
            
            $stmt = $connection->prepare($this->dbquerybuilder->update(array_combine($queryfields, $queryvalues))->where(['id' => '?'])->buildQuery());

            foreach($formvalues as $formvalueindex => $formvalue) {
                $stmt->bindValue($formvalueindex + 1, $formvalue, is_integer($formvalue) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
            }
            
            if ($stmt->execute()) {
                return $postid;
            } else {
                throw new GenericServerException(ExceptionResponseEnum::postNotUpdated($postid));
            }
        } else {
            throw new EmptyDataArrayException(ExceptionResponseEnum::DATA_ARRAY_EMPTY, 400);
        }
    }
    
    public function delete(\PDO $connection, string $postid)
    {
        $post = $this->findOne($connection, $postid);
        if ($post) {
            $stmt = $connection->prepare($this->dbquerybuilder->delete()->where(['id' => '?'])->buildQuery());
            $stmt->bindParam(1, $postid, \PDO::PARAM_STR);
            if ($stmt->execute()) {
                return $postid;
            } else {
                throw new GenericServerException(ExceptionResponseEnum::postNotDeleted($postid));
            }
        }
    }
}