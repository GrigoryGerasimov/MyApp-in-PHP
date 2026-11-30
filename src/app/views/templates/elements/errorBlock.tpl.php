<?php


declare(strict_types=1);

error_reporting(E_ALL);

function showErrorBlock(array $errorsarray, string $validationparam): void
{
    if (!empty($errorsarray) && array_key_exists($validationparam, $errorsarray)) {
        
        echo '<p class="text-red-500 text-xs italic">Este campo es obligatorio</p>';
        
    }
}