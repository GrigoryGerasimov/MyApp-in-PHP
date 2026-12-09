<?php

declare(strict_types=1);

namespace MyApp\Views\templates\elements\alerts;

?>

<div role="alert" class="p-6">
  <div class="bg-red-700 text-white font-bold rounded-t px-4 py-2">
    Fallo
  </div>
  <div class="border border-t-0 border-red-500 rounded-b bg-red-200 px-4 py-3 text-red-700">
    <p>Desafortunadamente la operación ha fallado: <?php echo $_SESSION['failure'] ?></p>
  </div>
</div>