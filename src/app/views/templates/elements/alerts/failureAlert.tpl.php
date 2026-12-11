<?php

declare(strict_types=1);

namespace MyApp\Views\templates\elements\alerts;

use function MyApp\Core\utils\isFieldPresent;

$failureMessage = session_status() === PHP_SESSION_ACTIVE && isFieldPresent($_SESSION, 'failure') ? $_SESSION['failure'] : '';

?>

<div role="alert" class="p-6">
  <div class="bg-red-700 text-white font-bold rounded-t px-4 py-2">
    Fallo
  </div>
  <div class="border border-t-0 border-red-500 rounded-b bg-red-200 px-4 py-3 text-red-700">
    <p><?php echo mb_ucfirst(string: $failureMessage, encoding: 'UTF-8') ?></p>
  </div>
</div>