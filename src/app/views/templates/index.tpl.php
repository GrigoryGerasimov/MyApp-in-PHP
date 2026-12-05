<?php 

declare(strict_types=1);

namespace MyApp\Views\templates;

$pageTitle = 'My App - Publicaciones';

?>

<!DOCTYPE html>
<html lang='es'>

<?php 

require TPL . 'elements/head.tpl.php';

?>

<body class="relative pt-45 lg:pt-17 grid h-screen grid-rows-[auto_1fr_auto] bg-gray-200">

<header class="fixed top-0 right-0 left-0">

<?php 

include TPL . 'elements/header.tpl.php';

?>

</header>

<main class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 gap-5 p-6">

<?php 

if (isset($posts) && !empty($posts)) {
    foreach($posts as $post) {
        include TPL . 'elements/post.tpl.php';
    }
}

?>

</main>

<footer>

<?php 

include TPL . 'elements/footer.tpl.php';

?>

</footer>
</body>
</html>