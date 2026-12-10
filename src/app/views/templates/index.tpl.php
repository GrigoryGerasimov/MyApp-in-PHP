<?php 

declare(strict_types=1);

namespace MyApp\Views\templates;

use function MyApp\Core\utils\isFieldPresent;

$pageTitle = 'My App - Publicaciones';
$actionSuccessful = session_status() === PHP_SESSION_ACTIVE && isFieldPresent($_SESSION, 'success');
$actionFailed = session_status() === PHP_SESSION_ACTIVE && isFieldPresent($_SESSION, 'failure');

?>

<!DOCTYPE html>
<html lang='es'>

<?php 

require TPL . 'elements/head.tpl.php';

?>

<body class="relative pt-30 lg:pt-17 grid h-screen grid-rows-[auto_1fr_auto] bg-white">

<header class="fixed top-0 right-0 left-0">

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

?>

<div class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 gap-5 p-6 lg:py-16">

<?php 

if (isset($posts) && !empty($posts)) {
    foreach($posts as $post) {
        include TPL . 'elements/post.tpl.php';
    }
}

?>

</div>

<div>

<?php 

include TPL . 'elements/pagination.tpl.php';

?>

</div>

</main>

<footer>

<?php 

include TPL . 'elements/footer.tpl.php';

?>

</footer>
</body>
</html>