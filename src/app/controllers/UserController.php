<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\App\models\User;
use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Controllers\interfaces\StorableInterface;
use MyApp\Core\validation\Validator;

use function MyApp\Core\utils\renderView;
use function MyApp\Core\utils\redirect;
use MyApp\Core\alerting\enums\SuccessAlertEnum;

class UserController implements 
    ControllerInterface,
    StorableInterface
{
    private \PDO $connection;
    private User $user;
    private Validator $validator;
    
    public function __construct(\PDO $connection, User $user, Validator $validator)
    {
        $this->connection = $connection;
        $this->user = $user;
        $this->validator = $validator;
    }
    
    public function store(): void
    {
        $errors = [];
        if (!empty($_POST)) {
            $this->validator->setData($_POST)->handle();
            $errors = $this->validator->getErrors();
        }
        if (!empty($_POST) && !$this->validator->hasErrors()) {
            $result = $this->user->store($this->connection, $_POST);
            if ($result) {
                $newUser = $this->user->findOne($this->connection, $result);
                $_SESSION['signedInUser'] = $newUser;
                $_SESSION['success'] = SuccessAlertEnum::userRegistered();
                redirect('/');
            }
        }
        if (empty($_POST) || $this->validator->hasErrors()) {
            $responseCode = $this->validator->hasErrors() ? 400 : 200;
            echo renderView('auth/register.tpl.php', $responseCode, ['errors' => $errors]);
            exit();
        }
    }
}