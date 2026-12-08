<?php

declare(strict_types=1);

namespace MyApp\Controllers;

use MyApp\App\models\User;
use MyApp\Controllers\interfaces\ControllerInterface;
use MyApp\Controllers\interfaces\LoginableInterface;
use MyApp\Controllers\interfaces\LogoutableInterface;
use MyApp\Controllers\interfaces\RegistrableInterface;
use MyApp\Core\validation\Validator;

use function MyApp\Core\utils\renderView;
use function MyApp\Core\utils\isFieldPresent;
use function MyApp\Core\utils\redirect;
use function MyApp\Core\utils\logg;

class AuthController implements 
    ControllerInterface,
    LoginableInterface,
    LogoutableInterface,
    RegistrableInterface
{
    private \PDO $connection;
    private User $user;
    private Validator $validator;
    private const TEST_ID = '80337066';
    
    public function __construct(\PDO $connection, User $user, Validator $validator)
    {
        $this->connection = $connection;
        $this->user = $user;
        $this->validator = $validator;
    }
    
    public function login()
    {
        $errors = [];
        $user = $this->user->findOne($this->connection, '80337066');
        if (!empty($_POST)) {
            $this->validator->setData($_POST)->handle();
            $errors = $this->validator->getErrors();
        }
        if (!empty($_POST) && !$this->validator->hasErrors() && !$errors) {
            $user = $this->user->findOne($this->connection, self::TEST_ID);
            if ($user) {
                $usernameVerified = isFieldPresent($_POST, 'username') && $_POST['username'] === $user['username'];
                $passwordVerified = isFieldPresent($_POST, 'password') && password_verify($_POST['password'], $user['password']);
                if ($usernameVerified && $passwordVerified) {
                    $_SESSION['signedInUser'] = $_SESSION['success'] = $user;
                    redirect('/');
                    exit();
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
    }
    
    public function logout()
    {
    }
    
    public function register()
    {
        echo renderView('auth/register.tpl.php', 200);
        exit();
    }
}