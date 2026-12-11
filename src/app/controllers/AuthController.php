<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\App\models\User;
use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Controllers\interfaces\LoginableInterface;
use MyApp\Controllers\interfaces\LogoutableInterface;
use MyApp\Controllers\interfaces\RegistrableInterface;
use MyApp\Core\validation\Validator;
use MyApp\Core\exceptions\DataNotFoundException;
use MyApp\Core\exceptions\UserNotFoundException;
use MyApp\Core\alerting\enums\SuccessAlertEnum;

use function MyApp\Core\utils\renderView;
use function MyApp\Core\utils\isFieldPresent;
use function MyApp\Core\utils\redirect;

class AuthController implements 
    ControllerInterface,
    LoginableInterface,
    LogoutableInterface,
    RegistrableInterface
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
    
    public function login()
    {
        try {
            $errors = [];
            if (!empty($_POST)) {
                $this->validator->setData($_POST)->handle();
                $errors = $this->validator->getErrors();
            }
            $loginFieldsPresent = isFieldPresent($_POST, 'username') && isFieldPresent($_POST, 'password');
            $noErrorsPresent = !$this->validator->hasErrors() && !$errors;
            if ($loginFieldsPresent && $noErrorsPresent) {
                $user = $this->user->findOne($this->connection, $_POST['username']);
                if ($user) {
                    $usernameVerified = $_POST['username'] === $user['username'];
                    $passwordVerified = password_verify($_POST['password'], $user['password']);
                    if ($usernameVerified && $passwordVerified) {
                        $_SESSION['signedInUser'] = $user;
                        $_SESSION['success'] = SuccessAlertEnum::LOGIN->value;
                        redirect('/');
                    } else {
                        $errors = array(
                            'username' => ['login'],
                            'password' => ['login']
                        );
                        echo renderView('auth/login.tpl.php', 400, ['errors' => $errors]);
                        exit();
                    }
                }
            }
            if (empty($_POST) || $this->validator->hasErrors()) {
                $responseCode = $this->validator->hasErrors() ? 400 : 200;
                echo renderView('auth/login.tpl.php', $responseCode, ['errors' => $errors]);
                exit();
            }
        } catch (DataNotFoundException $err) {
            $_SESSION['failure'] = $err->getMessage();
            redirect('/auth/register');
        }
    }
    
    public function logout()
    {
        if ($_SESSION['signedInUser']) {
            unset($_SESSION['signedInUser']);
            redirect('/');
        } else {
            throw new UserNotFoundException('Usuario no había iniciado sesión');
        }
    }
    
    public function register()
    {
        echo renderView('auth/register.tpl.php', 200);
        exit();
    }
}