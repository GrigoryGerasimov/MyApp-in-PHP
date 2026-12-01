<?php


declare(strict_types=1);

error_reporting(E_ALL);

$pageTitle = "My App - Editar la publicación $id";


?>

<!DOCTYPE html>
<html lang='es'>

<?php 


require VIEWS.'/templates/elements/head.tpl.php';


?>

<body class="grid h-screen grid-rows-[auto_1fr_auto] bg-gray-200">

<header>

<?php 


include VIEWS.'/templates/elements/header.tpl.php';


?>

</header>

<main class="grid justify-items-center p-6">

<?php 


require_once VIEWS.'/templates/elements/postForm.tpl.php';


?>

</main>

<footer>

<?php 


include VIEWS.'/templates/elements/footer.tpl.php';


?>

</footer>
</body>
</html>