<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

use MyApp\Core\exceptions\ProcessTerminateException;
use MyApp\Core\exceptions\controllers\ExceptionController;

function logg(mixed $data, bool $exit = false): void
{
    echo '<pre style="padding:20px">';
    echo var_dump($data);
    if ($exit) {
        try {
            throw new ProcessTerminateException('Terminating process for debugging purpose', 500);
        } catch (ProcessTerminateException $err) {
            (new ExceptionController($err))->debug();
        }
    }
    echo '</pre>';
}

?>