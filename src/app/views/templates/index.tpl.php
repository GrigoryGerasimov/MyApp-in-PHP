<?php 


declare(strict_types=1);

error_reporting(E_ALL);

$pageTitle = 'My App - Publicaciones';


?>

<!DOCTYPE html>
<html lang='es'>

<?php 


require VIEWS.'/templates/elements/head.tpl.php';


?>

<body class="relative pt-45 lg:pt-17 grid h-screen grid-rows-[auto_1fr_auto] bg-gray-200">

<header class="fixed top-0 right-0 left-0">

<?php 


include VIEWS.'/templates/elements/header.tpl.php';


?>

</header>

<main class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 gap-5 p-6">

<?php 


foreach($posts as $post) {
    
    include VIEWS.'/templates/elements/post.tpl.php';
    
}


?>

</main>

<footer>

<?php 


include VIEWS.'/templates/elements/footer.tpl.php';


?>

</footer>
</body>
</html>