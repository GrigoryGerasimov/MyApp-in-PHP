<?php 

declare(strict_types=1);

if (!isset($error)) {
    exit();
}

$pageTitle = "{$error->getCode()} - {$error->getMessage()}";

?>

<!DOCTYPE html>
<html lang='es'>

<?php 

require VIEWS.'/templates/elements/head.tpl.php';

?>

<body class="grid h-screen grid-rows-[auto_1fr_auto]">
<header>

<?php 

include VIEWS.'/templates/elements/header.tpl.php';

?>

</header>

<main class="grid justify-center content-center bg-gray-200 p-6">

<p class="text-7xl"><?php echo $error->getCode() . ' - ' . strtoupper($error->getMessage())?></p>

</main>

<footer>

<?php 

include VIEWS.'/templates/elements/footer.tpl.php';

?>

</footer>
</body>
</html>