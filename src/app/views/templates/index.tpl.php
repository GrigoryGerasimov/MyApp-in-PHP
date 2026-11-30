<?php 


declare(strict_types=1);

error_reporting(E_ALL);

$pageTitle = 'My App - Main';


?>

<!DOCTYPE html>
<html lang='es'>

<?php 


require VIEWS.'/templates/elements/head.tpl.php';


?>

<body class="relative pt-15 grid h-screen grid-rows-[auto_1fr_auto]">

<header class="fixed top-0 right-0 left-0">

<?php 


include VIEWS.'/templates/elements/header.tpl.php';


?>

</header>

<main class="grid grid-cols-5 gap-5 md:grid-cols-3 md:gap-3 bg-gray-200 p-6">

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