<?php

declare(strict_types=1);

namespace MyApp\Views\templates\elements\alerts;

use function MyApp\Core\utils\isFieldPresent;

$successMessage = session_status() === PHP_SESSION_ACTIVE && isFieldPresent($_SESSION, 'success') ? $_SESSION['success'] : '';

?>

<div role="alert" class="p-6">
  <div class="bg-green-700 text-white font-bold rounded-t px-4 py-2">
    Éxito
  </div>
  <div class="border border-t-0 border-green-500 rounded-b bg-green-200 px-4 py-3 text-green-700">
    <p><?php echo mb_ucfirst(string: $successMessage, encoding: 'UTF-8') ?></p>
  </div>
</div>