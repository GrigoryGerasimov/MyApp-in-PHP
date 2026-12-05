<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\App\models\Post;
use MyApp\Core\validation\Validator;
use MyApp\Controllers\interfaces\AllReadableInterface;
use MyApp\Controllers\interfaces\AllShowableInterface;
use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Controllers\interfaces\CreatableInterface;
use MyApp\Controllers\interfaces\DestroyableInterface;
use MyApp\Controllers\interfaces\EditableInterface;
use MyApp\Controllers\interfaces\OneReadableInterface;
use MyApp\Controllers\interfaces\OneShowableInterface;
use MyApp\Controllers\interfaces\StorableInterface;
use MyApp\Controllers\interfaces\UpdatableInterface;

use function MyApp\Core\utils\renderView;
use function MyApp\Core\utils\redirect;

class PostController implements
    AllReadableInterface,
    AllShowableInterface,
    ControllerInterface,
    CreatableInterface,
    DestroyableInterface,
    EditableInterface,
    OneReadableInterface,
    OneShowableInterface,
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
        $errors = [];

        if (!empty($_POST)) {
            $this->validator->setData($_POST)->handle();
            $errors = $this->validator->getErrors();
        }
        if (!empty($_POST) && !$this->validator->hasErrors()) {
            $result = $this->store($_POST);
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
    
    public function store(array $posts): bool
    {
        return $this->post->store($this->connection, $posts);
    }
    
    public function showAll(): void
    {
        $posts = $this->readAll();
        echo renderView('index.tpl.php', 200, ['posts' => $posts]);
        exit();
    }
    
    public function readAll(): array
    {
        return $this->post->findAll($this->connection);
    }
    
    public function showById(string $id): void
    {
        $post = $this->readById($id);
        echo renderView('postInfo.tpl.php', 200, ['post' => $post]);
        exit();
    }
    
    public function readById(string $id): array
    {
        return $this->post->findOne($this->connection, $id);
    }
    
    public function edit(string $id): void
    {
        $errors = [];
        $updateData = [];
        $post = $this->readById($id);
        if (empty($updateData) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            parse_str(file_get_contents('php://input'), $updateData);
            $this->validator->setData($updateData)->handle();
            $errors = $this->validator->getErrors();
        }
        if (!empty($updateData) && !$this->validator->hasErrors()) {
            $result = $this->update($id, $updateData);
            if ($result) {
                $_SESSION['success'] = $result;
                redirect('/');
                exit();
            }
        }
        if (empty($updateData) || $this->validator->hasErrors()) {
            $responseCode = $this->validator->hasErrors() ? 400 : 200;
            echo renderView('updatePost.tpl.php', $responseCode, ['id' => $id, 'post' => $post, 'updateData' => $updateData, 'errors' => $errors]);
            exit();
        }
    }
    
    public function update(string $id, array $posts): int|string
    {
        return $this->post->update($this->connection, $id, $posts);
    }
    
    public function destroy(string $id): int|string
    {
        $result = $this->post->delete($this->connection, $id);
        if ($result) {
            $_SESSION['success'] = $result;
        }
        redirect('/');
        exit();
    }
}