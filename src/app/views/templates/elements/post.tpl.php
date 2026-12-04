<?php 

declare(strict_types=1);

namespace MyApp\Views\templates\elements;

use function MyApp\Core\utils\protectData;
use function MyApp\Core\utils\isFieldPresent;

?>

<div class="w-full">
  <div class="h-100 bg-cover rounded-t lg:rounded-t-none lg:rounded-l text-center overflow-hidden" style="background-image: url(<?php echo isFieldPresent($post, 'url') ? $post['url'] : '' ?>">
  </div>
  <div class="border-r border-b border-l border-gray-400 lg:border-l-0 lg:border-t lg:border-gray-400 bg-white rounded-b lg:rounded-b-none lg:rounded-r <?php echo isFieldPresent($post, 'id') ? $_SERVER['REQUEST_URI'] === '/post/'.$post['id'] ? 'p-10' : 'p-5' : '' ?> flex flex-col justify-between leading-normal">
    <div class="mb-8">
      <p class="text-sm text-gray-600 flex items-center mb-5">
        <?php echo '#' . isFieldPresent($post, 'slug') ? protectData($post['slug']) : '' ?>
      </p>
      <div class="text-gray-900 font-bold text-xl mb-5"><a href=<?php echo isFieldPresent($post, 'id') ? $_SERVER['REQUEST_URI'] === '/post/'.$post['id'] ? '/post/'.$post['id'].'/edit' : '/post/'.$post['id'] : '' ?>><?php echo isFieldPresent($post, 'title') ? mb_ucfirst(string: protectData($post['title']), encoding: 'UTF-8') : '' ?></a></div>
      <p class="text-gray-700 text-base"><?php echo isFieldPresent($post, 'id') ? $_SERVER['REQUEST_URI'] === '/post/'.$post['id'] ? mb_ucfirst(string: protectData($post['content']), encoding: 'UTF-8') : mb_ucfirst(string: mb_substr(string: protectData($post['content']), start: 0, length: 250, encoding: 'UTF-8'), encoding: 'UTF-8') . '... ' : '' ?>
      
      <?php if(isFieldPresent($post, 'id') && $_SERVER['REQUEST_URI'] !== '/post/'.$post['id']): ?>
      <a class='font-bold italic' href=<?php echo '/post/'.$post['id']?>>leer más</a>
      <?php endif; ?>
      
      </p>
    </div>
    <div class="flex items-center">
    
    <?php 
    
    if (isFieldPresent($post, 'avatar') && !empty($post['avatar'])):
    
    ?>
    
    <img class="w-10 h-10 rounded-full mr-4" src="<?php echo isFieldPresent($post, 'avatar') ? $post['avatar'] : '' ?>" alt="Avatar <?php echo isFieldPresent($post, 'id') ? $post['id'] : '' ?>">
    
    <?php 
    
    endif;
    
    ?>
      <div class="text-sm">
        <p class="text-gray-900 leading-none mb-2"><?php echo isFieldPresent($post, 'author') ? mb_ucfirst(string: protectData($post['author']), encoding: 'UTF-8') : '' ?></p>
        <p class="text-gray-600">Created at: <?php echo isFieldPresent($post, 'created_at') ? protectData($post['created_at']) : '' ?></p>
        <p class="text-gray-600">Modified at: <?php echo isFieldPresent($post, 'modified_at') ? protectData($post['modified_at']) : '' ?></p>
      </div>
    </div>
  </div>
</div>