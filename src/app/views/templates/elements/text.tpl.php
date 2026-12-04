<?php 

declare(strict_types=1);

namespace MyApp\Views\templates\elements;

use function MyApp\Core\utils\isFieldPresent;

?>

<div class="rounded overflow-hidden shadow-lg">
  <img class="w-full" src="<?php echo isFieldPresent($textitem, 'url') ? $textitem['url'] : '' ?>" alt="Sunset panorama">
  <div class="px-6 py-4">
    <h1 class="font-bold text-xl my-5"><?php echo isFieldPresent($textitem, 'type') ? mb_ucfirst(string: $textitem['type'], encoding: 'UTF-8') : '' ?></h1>
    <p class="text-gray-700 text-base"><?php echo isFieldPresent($textitem, 'text') ? mb_ucfirst(string: $textitem['text'], encoding: 'UTF-8') : '' ?></p>
  </div>
  <div class="px-6 pt-4 pb-2">
  
    <?php 
    
    if (isFieldPresent($textitem, 'slugs')) {
        foreach ($textitem['slugs'] as $textitemslug):
      
    ?>
    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2"><?php echo '#' . $textitemslug?></span>
    <?php 
    
    endforeach;
    }
    
    ?>
  </div>
</div>