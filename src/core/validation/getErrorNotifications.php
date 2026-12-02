<?php


declare(strict_types=1);

error_reporting(E_ALL);

function getErrorNotifications(): array
{
    return [
        'required' => 'Este campo es obligatorio',
        'min' => 'Este campo es demasiado corto',
        'max' => 'Este campo es demasiado largo',
        'uri' => 'Por favor ingrese un URI correcto'
    ];
}