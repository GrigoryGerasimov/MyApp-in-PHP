<?php 


declare(strict_types=1);

error_reporting(E_ALL);


?>


<div class="rounded overflow-hidden shadow-lg">
  <img class="w-full" src="<?php echo $textItem['url']?>" alt="Sunset in the mountains">
  <div class="px-6 py-4">
    <h1 class="font-bold text-xl my-5"><?php echo ucfirst($textItem['type'])?></h1>
    <p class="text-gray-700 text-base"><?php echo ucfirst($textItem['text'])?></p>
  </div>
  <div class="px-6 pt-4 pb-2">
    <?php foreach ($textItem['slugs'] as $textItemSlug):?>
    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2"><?php echo '#' . $textItemSlug?></span>
    <?php endforeach;?>
  </div>
</div>