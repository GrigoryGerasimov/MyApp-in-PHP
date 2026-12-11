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
use MyApp\Controllers\interfaces\CountableInterface;
use MyApp\Controllers\interfaces\OffsetGettableInterface;
use MyApp\Core\pagination\Paginator;
use MyApp\Core\alerting\enums\SuccessAlertEnum;

use function MyApp\Core\utils\renderView;
use function MyApp\Core\utils\redirect;

class PostController implements
    ControllerInterface,
    CountableInterface,
    CreatableInterface,
    DestroyableInterface,
    EditableInterface,
    IndexableInterface,
    OffsetGettableInterface,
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
                $_SESSION['success'] = SuccessAlertEnum::postCreated();
                redirect('/');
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
        $posts = $this->getOffset(Paginator::getItemsPerPage(), Paginator::getCurrentPageStart());
        echo renderView('index.tpl.php', 200, ['posts' => $posts]);
        exit();
    }
    
    public function show(string $id): void
    {
        $post = $this->post->findOne($this->connection, $id);
        echo renderView('postInfo.tpl.php', 200, ['post' => $post]);
        exit();
    }
    
    public function count(): array
    {
        return $this->post->count($this->connection);
    }
    
    public function getOffset(string|int $limit, string|int $offset): array
    {
        return $this->post->offset($this->connection, $limit, $offset);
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
                $_SESSION['success'] = SuccessAlertEnum::postUpdated();
                redirect("/post/$id");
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
            $_SESSION['success'] = SuccessAlertEnum::postDeleted();
        }
        redirect('/');
    }
}