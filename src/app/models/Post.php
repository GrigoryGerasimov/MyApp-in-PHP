<?php


declare(strict_types=1);

namespace MyApp\App\app\models;


use MyApp\App\app\db\DbQueryBuilder;
use MyApp\App\core\exceptions\DataNotFound;
use MyApp\App\core\exceptions\EmptyDataArrayException;
use MyApp\App\core\exceptions\GenericServerException;


error_reporting(E_ALL);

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
    public function store(\PDO $connection, array $postsCollection): mixed
    {
        try {
            
            if (!empty($postsCollection)) {

                extract($postsCollection, EXTR_PREFIX_ALL, 'post');
                
                $post_id = !is_integer($post_id) ? intval($post_id) : $post_id;
                
                $stmt = $connection->prepare($this->dbquerybuilder->insert([
                    
                    'id', 'title', 'author', 'content', 'slug', 'url', 'avatar', 'created_at', 'modified_at'
                    
                ], [
                    
                    '?', '?', '?', '?', '?', '?', '?', '?', '?'
                    
                ])->buildQuery());
                
                $stmt->bindParam(1, $post_id, \PDO::PARAM_INT);
                $stmt->bindParam(2, $post_title, \PDO::PARAM_STR);
                $stmt->bindParam(3, $post_author, \PDO::PARAM_STR);
                $stmt->bindParam(4, $post_content, \PDO::PARAM_STR);
                $stmt->bindParam(5, $post_slug, \PDO::PARAM_STR);
                $stmt->bindParam(6, $post_url, \PDO::PARAM_STR);
                $stmt->bindParam(7, $post_avatar, \PDO::PARAM_STR);
                $stmt->bindParam(8, $post_created_at, \PDO::PARAM_STR);
                $stmt->bindParam(9, $post_modified_at, \PDO::PARAM_STR);

                if ($stmt->execute()) {
                    
                    return json_encode([
                        
                        'status' => 'success',
                        'code' => '201',
                        'result' => 'post created'
                        
                    ]);
                
                } else {
                    
                    throw new GenericServerException(
                        
                        json_encode([
                            
                            'status' => 'failed',
                            'code' => '500',
                            'result' => 'post not created'
                            
                        ])
                        );
                }
            
            } else {
                
                throw new EmptyDataArrayException('Data array empty', 400);
                
            }
            
        } catch (GenericServerException|EmptyDataArrayException $err) {
            
            $err->informUser();
            
        } catch (\Throwable $err){
            
            (new GenericServerException($err->getMessage()))->informUser();
            
        }
    }
    
    public function findAll(\PDO $connection): mixed
    {
        try {            
            $stmt = $connection->prepare($this->dbquerybuilder->select('*')->orderBy('created_at', DbQueryBuilder::ASC)->buildQuery());
            
            if ($stmt->execute()) {
                
                $result = $stmt->fetchAll();
                
                if (!$result) {
                    
                    throw new DataNotFound('No posts found');
                    
                }
                
                return $result;
                
            } else {
                
                throw new GenericServerException('Database connection went wrong, please try again later');
                
            }
            
        } catch (DataNotFound|GenericServerException $err) {
            
            $err->informUser();
            
        } catch (\Throwable $err){
            
            (new GenericServerException($err->getMessage()))->informUser();
            
        }
    }
    
    public function findOne(\PDO $connection, string $postId): mixed
    {
        try {
            
            $stmt = $connection->prepare($this->dbquerybuilder->select('*')->where(['id'=>'?'])->buildQuery());
            
            $stmt->bindParam(1, $postId, \PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                
                $result = $stmt->fetch(\PDO::FETCH_ASSOC);
                
                if (!$result) {
                    
                    throw new DataNotFound("Post with id $postId not found");
                    
                }
                
                return $result;
                
            } else {
                
                throw new GenericServerException('Database connection went wrong, please try again later');
                
            }
            
        } catch (DataNotFound|GenericServerException $err) {
            
            $err->informUser();
            
        } catch (\Throwable $err){
            
            (new GenericServerException($err->getMessage()))->informUser();
            
        }
    }
    
    public function update(\PDO $connection, string $postId, array $postsCollection): mixed
    {
        try {
            
            if (!empty($postsCollection)) {
                
                extract($postsCollection, EXTR_PREFIX_ALL, 'post');
                
                $post_id = !is_integer($post_id) ? intval($post_id) : $post_id;
                
                $stmt = $connection->prepare($this->dbquerybuilder->update([
                    
                    'id' => '?',
                    'title' => '?',
                    'author' => '?',
                    'content' => '?',
                    'slug' => '?',
                    'url' => '?',
                    'avatar' => '?',
                    'created_at' => '?',
                    'modified_at' => '?'

                ])->where(['id' => '?'])->buildQuery());

                $stmt->bindParam(1, $post_id, \PDO::PARAM_INT);
                $stmt->bindParam(2, $post_title, \PDO::PARAM_STR);
                $stmt->bindParam(3, $post_author, \PDO::PARAM_STR);
                $stmt->bindParam(4, $post_content, \PDO::PARAM_STR);
                $stmt->bindParam(5, $post_slug, \PDO::PARAM_STR);
                $stmt->bindParam(6, $post_url, \PDO::PARAM_STR);
                $stmt->bindParam(7, $post_avatar, \PDO::PARAM_STR);
                $stmt->bindParam(8, $post_created_at, \PDO::PARAM_STR);
                $stmt->bindParam(9, $post_modified_at, \PDO::PARAM_STR);
                $stmt->bindParam(10, $postId, \PDO::PARAM_STR);

                if ($stmt->execute()) {
                    
                    return json_encode([
                        
                        'status' => 'success',
                        'code' => '200',
                        'result' => "post with id $postId updated"
                        
                    ]);
                
                } else {
                    
                    throw new GenericServerException(json_encode([
                        
                        'status' => 'failed',
                        'code' => '500',
                        'result' => "post with id $postId could not be updated"
                        
                    ]));
                }
            
            } else {
                
                throw new EmptyDataArrayException('Data array empty', 400);
                
            }
            
        } catch (GenericServerException|EmptyDataArrayException $err) {
            
            $err->informUser();
            
        } catch (\Throwable $err){
            
            (new GenericServerException($err->getMessage()))->informUser();
            
        }
    }
    
    public function delete(\PDO $connection, string $postId): mixed
    {
        try {

            if (!$this->findOne($connection, $postId)) {
                
                throw new DataNotFound("Post with id $postId could not be found");
                
            }
            
            $stmt = $connection->prepare($this->dbquerybuilder->delete()->where(['id' => '?'])->buildQuery());

            $stmt->bindParam(1, $postId, \PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                
                return json_encode([
                    
                    'status' => 'success',
                    'code' => '200',
                    'result' => "post with id $postId deleted"
                    
                ]);
                
            } else {
                
                throw new GenericServerException(json_encode([
                    
                    'status' => 'failed',
                    'code' => '500',
                    'result' => "post with id $postId could not be deleted"
                    
                ]));
                
            }
            
        } catch (DataNotFound|GenericServerException $err) {
            
            $err->informUser();
            
        } catch (\Throwable $err){
            
            (new GenericServerException($err->getMessage()))->informUser();
            
        }
    }
}