<?php

declare(strict_types=1);

namespace MyApp\Views\templates\elements;

use function MyApp\Core\utils\isFieldPresent;

?>

<a href="<?php echo isFieldPresent($authItem, 'path') ? $authItem['path'] : '' ?>" class="block mt-4 lg:inline-block lg:mt-0 text-white mr-4">
	<?php echo isFieldPresent($authItem, 'title') ? $authItem['title'] : ''?>
</a>