<?php


declare(strict_types=1);

namespace MyApp\App\app\controllers;


use MyApp\App\app\models\Post;
use MyApp\App\app\db\DbQueryBuilder;
use MyApp\App\core\exceptions\DataNotFound;
use MyApp\App\core\validation\Validator;


error_reporting(E_ALL);

class PostController extends AbstractController
{
    private \PDO $connection;
    
    private Post $post;
    
    
    public function __construct(\PDO $connection)
    {
        if (!isset($this->connection)) {
            
            $this->connection = $connection;
            
        }
        
        if (!isset($this->post)) {
            
            $this->post = new Post(new DbQueryBuilder(dbname: 'posts'));
            
        }
    }
    
    public function create()
    {
        $errors = [];
        
        $validationRules = getValidationRules();
        
        $validator = new Validator($validationRules, $_POST, $this->post->fillable);
        
        if (!empty($_POST)) {
            
            $validator->handle();
            
            $errors = $validator->getErrors();
            
        }
        
        if (!empty($_POST) && !$validator->hasErrors()) {
            
            $result = json_decode($this->store($_POST));
            
            if (isset($result->status) && $result->status === 'success') {
                
                header('Location: /');
                
                exit();
                
            }
        }
        
        if (empty($_POST) || $validator->hasErrors()) {
            
            require_once VIEWS.'/templates/createPost.tpl.php';
        }
    }
    
    public function store(array $posts)
    {
        return $this->post->store($this->connection, $posts);
    }
    
    public function showAll()
    {
        $posts = $this->readAll();
        
        if (!empty($posts)) {
            
            require_once VIEWS.'/templates/index.tpl.php';
            
        }
    }
    
    public function readAll()
    {
        return $this->post->findAll($this->connection);
    }
    
    public function showById(string $id)
    {
        $post = $this->readById($id);
        
        if (isset($post)) {
            
            require_once VIEWS.'/templates/postInfo.tpl.php';
            
        }
    }
    
    public function readById(string $id)
    {
        return $this->post->findOne($this->connection, $id);
    }
    
    public function edit(string $id)
    {
        $errors = [];
        
        $validationRules = getValidationRules();
        
        parse_str(file_get_contents('php://input'), $updatedata);
        
        $validator = new Validator($validationRules, $updatedata, $this->post->fillable);
        
        $post = $this->readById($id);
        
        if (!isset($post)) {
            
            throw new DataNotFound("Post with id $id could not be found");
            
        }
        
        if (!empty($updatedata)) {
            
            $validator->handle();
            
            $errors = $validator->getErrors();
            
        }
        
        if (!empty($updatedata) && !$validator->hasErrors()) {
            
            $result = json_decode($this->update($id, $updatedata));

            if (isset($result->status) && $result->status === 'success') {
                
                header('Location: /');
                
                exit();
                
            }
        }
        
        if (empty($updatedata) || $validator->hasErrors()) {
            
            require_once VIEWS.'/templates/updatePost.tpl.php';
        }
    }
    
    public function update(string $id, array $posts)
    {
        return $this->post->update($this->connection, $id, $posts);
    }
    
    public function destroy(string $id)
    {
        $result = json_decode($this->post->delete($this->connection, $id));

        if (isset($result->status) && $result->status === 'success') {
            
            header('Location: /');
            
            exit();
            
        }
    }
}