<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

use MyApp\Core\exceptions\ProcessTerminateException;

function logg(mixed $data, bool $exit = false): void
{
    echo '<pre style="padding:20px">';
    echo var_dump($data);
    if ($exit) {
        throw new ProcessTerminateException('Terminating process for debugging purpose', 500);
    }
    echo '</pre>';
}

?>