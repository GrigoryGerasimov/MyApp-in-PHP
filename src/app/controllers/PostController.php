<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\App\models\Post;
use MyApp\Core\validation\Validator;
use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Controllers\interfaces\CreatableInterface;
use MyApp\Controllers\interfaces\DestroyableInterface;
use MyApp\Controllers\interfaces\EditableInterface;
use MyApp\Controllers\interfaces\IndexableInterface;
use MyApp\Controllers\interfaces\ShowableInterface;
use MyApp\Controllers\interfaces\StorableInterface;
use MyApp\Controllers\interfaces\UpdatableInterface;

use function MyApp\Core\utils\renderView;
use function MyApp\Core\utils\redirect;

class PostController implements
    ControllerInterface,
    CreatableInterface,
    DestroyableInterface,
    EditableInterface,
    IndexableInterface,
    ShowableInterface,
    StorableInterface,
    UpdatableInterface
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
        echo renderView('createPost.tpl.php', 200);
        exit();
    }
    
    public function store(): void
    {
        $errors = [];
        if (!empty($_POST)) {
            $this->validator->setData($_POST)->handle();
            $errors = $this->validator->getErrors();
        }
        if (!empty($_POST) && !$this->validator->hasErrors()) {
            $result = $this->post->store($this->connection, $_POST);
            if ($result) {
                $_SESSION['success'] = $result;
                redirect('/');
                exit();
            }
        }
        if (empty($_POST) || $this->validator->hasErrors()) {
            $responseCode = $this->validator->hasErrors() ? 400 : 200;
            echo renderView('createPost.tpl.php', $responseCode, ['errors' => $errors]);
            exit();
        }
    }
    
    public function index(): void
    {
        $posts = $this->post->findAll($this->connection);
        echo renderView('index.tpl.php', 200, ['posts' => $posts]);
        exit();
    }
    
    public function show(string $id): void
    {
        $post = $this->post->findOne($this->connection, $id);
        echo renderView('postInfo.tpl.php', 200, ['post' => $post]);
        exit();
    }
    
    public function edit(string $id): void
    {
        $post = $this->post->findOne($this->connection, $id);
        echo renderView('updatePost.tpl.php', 200, ['id' => $id, 'post' => $post]);
        exit();
    }
    
    public function update(string $id): void
    {
        $errors = [];
        $updateData = [];
        if (empty($updateData)) {
            parse_str(file_get_contents('php://input'), $updateData);
            $this->validator->setData($updateData)->handle();
            $errors = $this->validator->getErrors();
        }
        if (!empty($updateData) && !$this->validator->hasErrors()) {
            $result = $this->post->update($this->connection, $id, $updateData);
            if ($result) {
                $_SESSION['success'] = $result;
                redirect("/post/$id");
                exit();
            }
        }
        if (empty($updateData) || $this->validator->hasErrors()) {
            $responseCode = $this->validator->hasErrors() ? 400 : 200;
            echo renderView('updatePost.tpl.php', $responseCode, ['id' => $id, 'updateData' => $updateData, 'errors' => $errors]);
            exit();
        }
    }
    
    public function destroy(string $id): void
    {
        $result = $this->post->delete($this->connection, $id);
        if ($result) {
            $_SESSION['success'] = $result;
        }
        redirect('/');
        exit();
    }
}