<?php

declare(strict_types=1);

namespace MyApp\Views\templates;

use function MyApp\Core\utils\isFieldPresent;

$pageTitle = 'My App - Editar la publicación' . isset ($id) ?: ''; 

?>

<!DOCTYPE html>
<html lang='es'>

<?php 

require TPL . 'elements/head.tpl.php';

?>

<body class="grid h-screen grid-rows-[auto_1fr_auto] bg-white">

<header>

<?php 

include TPL . 'elements/header.tpl.php';

?>

</header>

<main class="grid content-start p-6">

<?php 

if (session_status() === PHP_SESSION_ACTIVE && isFieldPresent($_SESSION, 'success')) {
    include TPL . 'elements/alerts/successAlert.tpl.php';
    unset($_SESSION['success']);
}

require_once TPL . 'elements/forms/postForm.tpl.php';

?>

</main>

<footer>

<?php 

include TPL . 'elements/footer.tpl.php';

?>

</footer>
</body>
</html>