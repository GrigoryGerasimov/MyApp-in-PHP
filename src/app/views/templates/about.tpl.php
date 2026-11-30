<?php 


declare(strict_types=1);

error_reporting(E_ALL);

$pageTitle = 'My App - About Us';

$about = array(
    [
        "type" => "about us",
        "text" => "lorem ipsum dolor sit amet consectetur adipisicing elit. Repellat ullam beatae doloremque cupiditate eveniet ea eaque quaerat nostrum, dignissimos eos aspernatur accusantium, explicabo repellendus sapiente sit cumque at quas nam?"
    ]
);


?>

<!DOCTYPE html>
<html lang='es'>

<?php 


require VIEWS.'/templates/elements/head.tpl.php';


?>

<body class="relative pt-15 grid h-screen grid-rows-[auto_1fr_auto]">

<header class="fixed top-0 right-0 left-0">

<?php 


include_once VIEWS.'/templates/elements/header.tpl.php';


?>

</header>

<main class="grid justify-items-center bg-gray-200 p-6">

<?php 


foreach($about as $aboutItem){
    
    $textItem = $aboutItem;
    
    include VIEWS.'/templates/elements/text.tpl.php';
    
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