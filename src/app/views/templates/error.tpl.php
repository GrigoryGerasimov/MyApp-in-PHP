<?php 

declare(strict_types=1);

namespace MyApp\Views\templates;

if (!isset($error)) {
    exit();
}

$pagetitle = "{$error->getCode()} - {$error->getMessage()}";

?>

<!DOCTYPE html>
<html lang='es'>

<?php 

require TPL . 'elements/head.tpl.php';

?>

<body class="grid h-screen grid-rows-[auto_1fr_auto]">
<header>

<?php 

include TPL . 'elements/header.tpl.php';

?>

</header>

<main class="grid justify-center content-center bg-gray-200 p-6">

<p class="text-7xl"><?php echo $error->getCode() . ' - ' . strtoupper($error->getMessage())?></p>

</main>

<footer>

<?php 

include TPL . 'elements/footer.tpl.php';

?>

</footer>
</body>
</html>