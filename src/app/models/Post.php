<?php

declare(strict_types=1);

namespace MyApp\App\app\models;

use MyApp\App\app\db\DbQueryBuilder;
use MyApp\App\core\exceptions\DataNotFound;
use MyApp\App\core\exceptions\EmptyDataArrayException;
use MyApp\App\core\exceptions\GenericServerException;
use MyApp\App\core\exceptions\controllers\ExceptionController;
use MyApp\App\app\db\enums\SortOrderEnum;
use MyApp\App\core\exceptions\enums\ExceptionResponseEnum;

class Post
{
    private DbQueryBuilder $dbquerybuilder;
    public array $fillable;
    
    public function __construct(DbQueryBuilder $dbquerybuilder)
    {
        if (!isset($this->dbquerybuilder)) {
            $this->dbquerybuilder = $dbquerybuilder;
            $this->fillable = ['title', 'author', 'content', 'slug'];
        }
    }
    
    public function store(\PDO $connection, array $postscollection)
    {
        try {
            if (!empty($postscollection)) {
                $post_id = !is_integer($postscollection['id']) ? intval($postscollection['id']) : $postscollection['id'];
                $postscollectionfiltered = array_filter($postscollection, fn ($postItem) => !empty($postItem));
                $queryfields = array_keys($postscollectionfiltered);
                $queryfieldslength = count($queryfields);
                $queryvalues = rtrim(str_repeat('?,', $queryfieldslength), ',');

                $stmt = $connection->prepare($this->dbquerybuilder->insert($queryfields, $queryvalues)->buildQuery());
                
                $stmt->bindValue(1, $post_id, \PDO::PARAM_INT);
                
                for ($i = 2; $i <= $queryfieldslength; $i++) {
                    $collectionkey = $queryfields[$i - 1];
                    $stmt->bindValue($i, $postscollectionfiltered[$collectionkey], \PDO::PARAM_STR);
                }
                if ($stmt->execute()) {
                    return $post_id;
                } else {
                    throw new GenericServerException(ExceptionResponseEnum::POST_CREATION_FAILED);
                }
            } else {
                throw new EmptyDataArrayException(ExceptionResponseEnum::DATA_ARRAY_EMPTY, 400);
            }
        } catch (GenericServerException|EmptyDataArrayException $err) {
            (new ExceptionController($err))->handle();
        } catch (\Throwable $err){
            (new ExceptionController($err))->handle();
        }
    }
    
    public function findAll(\PDO $connection)
    {
        try {            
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
        } catch (DataNotFound|GenericServerException $err) {
            (new ExceptionController($err))->handle();
        } catch (\Throwable $err){
            (new ExceptionController($err))->handle();
        }
    }
    
    public function findOne(\PDO $connection, string $postid)
    {
        try {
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
        } catch (DataNotFound|GenericServerException $err) {
            (new ExceptionController($err))->handle();
        } catch (\Throwable $err){
            (new ExceptionController($err))->handle();
        }
    }
    
    public function update(\PDO $connection, string $postid, array $postscollection)
    {
        try {
            if (!empty($postscollection)) {
                $post_id = !is_integer($postscollection['id']) ? intval($postscollection['id']) : $postscollection['id'];
                $postscollectionfiltered = array_filter($postscollection, fn ($postItem) => !empty($postItem));
                $queryfields = array_keys($postscollectionfiltered);
                $queryfieldslength = count($queryfields);
                $queryvalues = array_fill(0, $queryfieldslength, '?');
                
                $stmt = $connection->prepare($this->dbquerybuilder->update(array_combine($queryfields, $queryvalues))->where(['id' => '?'])->buildQuery());

                $stmt->bindValue(1, $post_id, \PDO::PARAM_INT);
                
                for ($i = 2; $i <= $queryfieldslength; $i++) {
                    $collectionkey = $queryfields[$i - 1];
                    $stmt->bindValue($i, $postscollectionfiltered[$collectionkey], \PDO::PARAM_STR);
                }
                
                $stmt->bindValue($queryfieldslength + 1, $postid, \PDO::PARAM_STR);

                if ($stmt->execute()) {
                    return $post_id;
                } else {
                    throw new GenericServerException(ExceptionResponseEnum::postNotUpdated($postid));
                }
            } else {
                throw new EmptyDataArrayException(ExceptionResponseEnum::DATA_ARRAY_EMPTY, 400);
            }
        } catch (GenericServerException|EmptyDataArrayException $err) {
            (new ExceptionController($err))->handle();
        } catch (\Throwable $err){
            (new ExceptionController($err))->handle();
        }
    }
    
    public function delete(\PDO $connection, string $postid)
    {
        try {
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
        } catch (DataNotFound|GenericServerException $err) {
            (new ExceptionController($err))->handle();
        } catch (\Throwable $err){
            (new ExceptionController($err))->handle();
        }
    }
}