<?php

declare(strict_types=1);

namespace MyApp\Views\templates;

use function MyApp\Core\utils\isFieldPresent;

$pageTitle = 'My App - Editar la publicación' . isset ($id) ?: ''; 
$actionSuccessful = session_status() === PHP_SESSION_ACTIVE && isFieldPresent($_SESSION, 'success');
$actionFailed = session_status() === PHP_SESSION_ACTIVE && isFieldPresent($_SESSION, 'failure');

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

if ($actionSuccessful) {
    include TPL . 'elements/alerts/successAlert.tpl.php';
    unset($_SESSION['success']);
} elseif ($actionFailed) {
    include TPL . 'elements/alerts/failureAlert.tpl.php';
    unset($_SESSION['failure']);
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