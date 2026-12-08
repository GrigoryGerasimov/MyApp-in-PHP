<?php


declare(strict_types=1);

namespace MyApp\Core\validation;

function getErrorNotifications(): array
{
    return [
        'required' => 'Este campo es obligatorio',
        'min' => 'Este campo es demasiado corto',
        'max' => 'Este campo es demasiado largo',
        'uri' => 'Por favor ingresa un URI correcto',
        'email' => 'Por favor ingresa tu correo electrónico en format correcto',
        'pattern' => 'Por favor ingresa los datos en format correcto',
        'checkPasswords' => 'Contraseñas no coinciden',
        'age' => 'Sólo mayor de edad',
        'login' => 'Algo es incorrecto: el nombre de usuario o la constraseña - inténtalo de nuevo'
    ];
}