<?php 


declare(strict_types=1);

error_reporting(E_ALL);


?>


<div class="w-full">
  <div class="h-100 bg-cover rounded-t lg:rounded-t-none lg:rounded-l text-center overflow-hidden" style="background-image: url(<?php echo $post['url'] ?>">
  </div>
  <div class="border-r border-b border-l border-gray-400 lg:border-l-0 lg:border-t lg:border-gray-400 bg-white rounded-b lg:rounded-b-none lg:rounded-r <?php echo $_SERVER['REQUEST_URI'] === '/post/'.$post['id'] ? 'p-10' : 'p-5' ?> flex flex-col justify-between leading-normal">
    <div class="mb-8">
      <p class="text-sm text-gray-600 flex items-center mb-5">
        <?php echo '#' . protectData($post['slug']) ?>
      </p>
      <div class="text-gray-900 font-bold text-xl mb-5"><a href=<?php echo $_SERVER['REQUEST_URI'] === '/post/'.$post['id'] ? '/post/'.$post['id'].'/edit' : '/post/'.$post['id'] ?>><?php echo ucfirst(protectData($post['title'])) ?></a></div>
      <p class="text-gray-700 text-base"><?php echo $_SERVER['REQUEST_URI'] === '/post/'.$post['id'] ? ucfirst(protectData($post['content'])) : ucfirst(mb_substr(protectData($post['content']), 0, 250, 'UTF-8')) . '... ' ?>
      <?php if($_SERVER['REQUEST_URI'] !== '/post/'.$post['id']): ?>
      <a class='font-bold italic' href=<?php echo '/post/'.$post['id']?>>leer más</a>
      <?php endif; ?>
      </p>
    </div>
    <div class="flex items-center">
    <?php 
    
    if (!empty($post['avatar'])):
    
    ?>
    
    <img class="w-10 h-10 rounded-full mr-4" src="<?php echo $post['avatar']?>" alt="Avatar <?php echo $post['id']?>">
    
    <?php 
    
    endif;
    
    ?>
      <div class="text-sm">
        <p class="text-gray-900 leading-none mb-2"><?php echo ucfirst(protectData($post['author']))?></p>
        <p class="text-gray-600">Created at: <?php echo protectData($post['created_at'])?></p>
        <p class="text-gray-600">Modified at: <?php echo protectData($post['modified_at'])?></p>
      </div>
    </div>
  </div>
</div>