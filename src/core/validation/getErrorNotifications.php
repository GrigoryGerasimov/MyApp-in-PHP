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
        'unique' => 'Esta varianta ya existe - por favor ingresa algo diferente',
        'pattern' => 'Por favor ingresa los datos en format correcto',
        'checkPasswords' => 'Contraseñas no coinciden',
        'age' => 'Admitidos sólo mayores de edad',
        'login' => 'Algo es incorrecto: el nombre de usuario o la constraseña - inténtalo de nuevo',
        'ext' => 'Por favor suba el archivo con una de las tres extensiones permitidas',
        'type' => 'Por favor suba el archivo con el correcto tipo MIME',
        'size' => 'El tamaño del archivo demasiado grande'
    ];
}