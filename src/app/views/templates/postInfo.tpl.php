<?php 

declare(strict_types=1);

namespace MyApp\Views\templates;

use function MyApp\Core\utils\isFieldPresent;

$pageTitle = 'My App - Publicación ' . (isFieldPresent($post, 'id') ? $post['id'] : '') . ' - ' . (isFieldPresent($post, 'title') ? $post['title'] : '');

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

<main class="grid justify-items-center p-6">

<?php 

include TPL . 'elements/post.tpl.php';

?>

</main>

<footer>

<?php 

include TPL . 'elements/footer.tpl.php';

?>

</footer>
</body>
</html>