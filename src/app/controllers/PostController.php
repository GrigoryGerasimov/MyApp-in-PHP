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
use MyApp\Core\exceptions\FileMaxSizeLimitException;
use MyApp\Core\uploading\FileUploader;

use function MyApp\Core\utils\renderView;
use function MyApp\Core\utils\redirect;
use function MyApp\Core\utils\logg;
use function MyApp\Core\utils\isFieldPresent;
use function MyApp\Core\utils\getUniqueId;
use function MyApp\Core\utils\convertFileEncoding;
use function MyApp\Core\utils\isDataArrEmpty;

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
    private const MAX_FILE_SIZE = 50_331_000;

    public function __construct(\PDO $connection, Post $post, Validator $validator)
    {
        $this->connection = $connection;
        $this->post = $post;
        $this->validator = $validator;
    }
    
    private function getData(): array
    {
        $errors = $data = [];
        if (!$this->checkContentLength()) {
            throw new FileMaxSizeLimitException();
        }
        if (!isDataArrEmpty($_POST)) {
            $data = $_POST;
            $this->validator->setData($data)->handle();
            if (!isDataArrEmpty($_FILES)) {
                $uploadedFiles = FileUploader::getUploadedFiles($_FILES);
                $this->validator->setData([...$data, ...$uploadedFiles])->handle();
            }
            $errors = $this->validator->getErrors();
        }
        return [$data, $errors];
    }
    
    private function getDataWithSavedFiles(array $input): array
    {
        $savedFiles = FileUploader::getSavedFiles('avatars');
        $data = [...$input, ...$savedFiles];
        return $data;
    }
    
    private function checkContentLength(): bool
    {
        return $_SERVER['CONTENT_LENGTH'] < MAX_FILE_SIZE;
    }
    
    public function create(): void
    {
        echo renderView('createPost.tpl.php', 200);
        exit();
    }
    
    public function store(): void
    {
        list($uploadedData, $errors) = $this->getData();
        if (!$this->validator->hasErrors()) {
            $uploadedData = $this->getDataWithSavedFiles($uploadedData);
            $result = $this->post->store($this->connection, $uploadedData);
            if ($result) {
                $_SESSION['success'] = SuccessAlertEnum::postCreated();
                redirect('/');
            }
        } else {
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
        list($updateData, $errors) = $this->getData();
        if (!$this->validator->hasErrors()) {
            $updateData = $this->getDataWithSavedFiles($updateData);
            $result = $this->post->update($this->connection, $id, $updateData);
            if ($result) {
                $_SESSION['success'] = SuccessAlertEnum::postUpdated();
                redirect("/post/$id");
            }
        } else {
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