<?php


declare(strict_types=1);

namespace MyApp\Core\validation;

function getErrorNotifications(): array
{
    return [
        'required' => 'Este campo es obligatorio',
        'min' => 'Este campo es demasiado corto',
        'max' => 'Este campo es demasiado largo',
        'uri' => 'Por favor ingrese un URI correcto'
    ];
}