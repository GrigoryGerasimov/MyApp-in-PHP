<?php

declare(strict_types=1);

namespace MyApp\App\app\controllers;

use MyApp\App\app\models\Post;
use MyApp\App\core\exceptions\controllers\ExceptionController;
use MyApp\App\core\validation\Validator;

class PostController extends AbstractController
{
    private \PDO $connection;
    private Post $post;
    private Validator $validator;

    public function __construct(\PDO $connection, Post $post, Validator $validator)
    {
        $this->connection = $connection;
        $this->post = $post;
        $this->validator = $validator;
    }
    
    public function create(): void
    {
        $errors = [];

        if (!empty($_POST)) {
            $this->validator->setData($_POST)->handle();
            $errors = $this->validator->getErrors();
        }
        if (!empty($_POST) && !$this->validator->hasErrors()) {
            $result = $this->store($_POST);
            if ($result) {
                echo renderView('index.tpl.php', 201, ['posts' => $this->readAll()]);
                exit();
            }
        }
        if (empty($_POST) || $this->validator->hasErrors()) {
            $responseCode = $this->validator->hasErrors() ? 400 : 200;
            echo renderView('createPost.tpl.php', $responseCode, ['errors' => $errors]);
            exit();
        }
    }
    
    public function store(array $posts)
    {
        try {
            return $this->post->store($this->connection, $posts);
        }
        catch (\Throwable $err){
            (new ExceptionController($err))->handle();
        }
    }
    
    public function showAll(): void
    {
        $posts = $this->readAll();
        if (!empty($posts)) {
            echo renderView('index.tpl.php', 200, ['posts' => $posts]);
            exit();
        }
    }
    
    public function readAll()
    {
        try {
            return $this->post->findAll($this->connection);
        } catch (\Throwable $err){
            (new ExceptionController($err))->handle();
        }
    }
    
    public function showById(string $id): void
    {
        $post = $this->readById($id);
        if (isset($post)) {
            echo renderView('postInfo.tpl.php', 200, ['post' => $post]);
            exit();
        }
    }
    
    public function readById(string $id)
    {
        try {
            return $this->post->findOne($this->connection, $id);
        } catch (\Throwable $err){
            (new ExceptionController($err))->handle();
        }
    }
    
    public function edit(string $id): void
    {
        $errors = [];
        $updatedata = [];
        $post = $this->readById($id);
        if (empty($updatedata) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            parse_str(file_get_contents('php://input'), $updatedata);
            $this->validator->setData($updatedata)->handle();
            $errors = $this->validator->getErrors();
        }
        if (!empty($updatedata) && !$this->validator->hasErrors()) {
            $result = $this->update($id, $updatedata);
            if ($result) {
                echo renderView('index.tpl.php', 200, ['posts' => $this->readAll()]);
                exit();
            }
        }
        if (empty($updatedata) || $this->validator->hasErrors()) {
            $responseCode = $this->validator->hasErrors() ? 400 : 200;
            echo renderView('updatePost.tpl.php', $responseCode, ['id' => $id, 'post' => $post, 'updatedata' => $updatedata, 'errors' => $errors]);
            exit();
        }
    }
    
    public function update(string $id, array $posts)
    {
        try {
            return $this->post->update($this->connection, $id, $posts);
        } catch (\Throwable $err){
            (new ExceptionController($err))->handle();
        }
    }
    
    public function destroy(string $id)
    {
        try {
            $result = $this->post->delete($this->connection, $id);
            if ($result) {
                echo renderView('index.tpl.php', 200, ['posts' => $this->readAll()]);
                exit();
            }
        } catch (\Throwable $err){
            (new ExceptionController($err))->handle();
        }
    }
}