<?php 

declare(strict_types=1);

namespace MyApp\Views\templates;

use function MyApp\Core\utils\isFieldPresent;

if (!isset($error)) {
    exit();
}
$pageTitle = "{$error->getCode()} - " . mb_ucfirst(string: $error->getMessage(), encoding: 'UTF-8');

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

if (session_status() === PHP_SESSION_ACTIVE && isFieldPresent($_SESSION, 'failure')) {
    include TPL . 'elements/alerts/failureAlert.tpl.php';
    unset($_SESSION['failure']);
}

?>

<p class="text-7xl text-center p-6 lg:py-16"><?php echo $error->getCode() . ' - ' . strtoupper($error->getMessage())?></p>

</main>

<footer>

<?php 

include TPL . 'elements/footer.tpl.php';

?>

</footer>
</body>
</html>