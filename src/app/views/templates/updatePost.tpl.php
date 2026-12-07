<?php

declare(strict_types=1);

namespace MyApp\Views\templates;

$pageTitle = 'My App - Editar la publicación' . isset ($id) ?: ''; 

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

<main class="grid justify-items-center p-6">

<?php 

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