<?php 

declare(strict_types=1);

namespace MyApp\Views\templates\elements;

use function MyApp\Core\utils\isFieldPresent;

?>

<div class="rounded overflow-hidden shadow-lg bg-gray-200">
  <img class="w-full" src="<?php echo isFieldPresent($textItem, 'url') ? $textItem['url'] : '' ?>" alt="Sunset panorama">
  <div class="px-10 py-5">
    <h1 class="font-bold text-xl my-5"><?php echo isFieldPresent($textItem, 'type') ? mb_ucfirst(string: $textItem['type'], encoding: 'UTF-8') : '' ?></h1>
    <p class="text-gray-700 text-base"><?php echo isFieldPresent($textItem, 'text') ? mb_ucfirst(string: $textItem['text'], encoding: 'UTF-8') : '' ?></p>
  </div>
  <div class="px-10 pt-5 pb-5">
  
    <?php 
    
    if (isFieldPresent($textItem, 'slugs')) {
        foreach ($textItem['slugs'] as $textItemSlug):
      
    ?>
    <span class="inline-block bg-gray-200 rounded-full text-sm font-semibold text-gray-700 mr-2 mb-2"><?php echo '#' . $textItemSlug?></span>
    <?php 
    
    endforeach;
    }
    
    ?>
  </div>
</div>