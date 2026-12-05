<?php

declare(strict_types=1);

namespace MyApp\Views\templates\elements;

use function MyApp\Core\utils\isFieldPresent;
use function MyApp\Core\utils\showErrorBlock;
use function MyApp\Core\utils\getFormValue;

?>

<div class="w-full">
  <div class="border-r border-b border-l border-gray-400 lg:border-l-0 lg:border-t lg:border-gray-400 bg-white rounded-b lg:rounded-b-none lg:rounded-r p-4 flex flex-col justify-between leading-normal">
    
    <div class="flex mb-6 text-gray-700 text-xl font-bold mb-2 px-6">
    <h1><?php echo isset($id) ? "Editar publicación $id" : 'Crear nueva publicación' ?></h1>
    </div>
    
    
<form class="w-full px-6" name='post-creation' action='' method='POST' enctype='x-www-form-urlencoded'>
    <div class="flex flex-wrap -mx-3 mb-6">
    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-red-500 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white" id="id" name="id" type="hidden" value="<?php echo isset($id) ? $id : mb_substr(string: uniqid('id_', true), start: strpos(uniqid('id_', true), '.') + 1, encoding: 'UTF-8')?>">
    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="title">
        Título de la publicación
      </label>
      <input class="appearance-none block w-full bg-gray-200 text-gray-700 border <?php echo isFieldPresent($errors, 'title') ? ' border-red-500' : 'border-gray-200' ?> rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="title" name="title" type="text" placeholder="título de tu post" value="<?php echo isset($id) ? getFormValue('title', $updateData, $post['title']) : getFormValue('title', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'title');
      
      ?>
    </div>
    <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="author">
        Nombre del Autor
      </label>
      <input class="appearance-none block w-full bg-gray-200 text-gray-700 border <?php echo isFieldPresent($errors, 'author') ? ' border-red-500' : 'border-gray-200' ?> rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="author" name="author" type="text" placeholder="tu nombre completo" value="<?php echo isset($id) ? getFormValue('author', $updateData, $post['author']) : getFormValue('author', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'author');
      
      ?>
    </div>
  </div>
  <div class="flex flex-wrap -mx-3 mb-6">
    <div class="w-full px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="content">
        Contenido
      </label>
      <textarea class="appearance-none block w-full h-full min-h-[100px] bg-gray-200 text-gray-700 border <?php echo isFieldPresent($errors, 'content') ? ' border-red-500' : 'border-gray-200' ?> rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="content" name="content" placeholder="tu nueva publicación"><?php echo isset($id) ? getFormValue('content', $updateData, $post['content']) : getFormValue('content', $_POST) ?></textarea>
      <?php 
      
      showErrorBlock($errors, 'content');
      
      ?>
    </div>
  </div>
  <div class="flex flex-wrap -mx-3 my-20">
    <div class="w-full md:w-1/3 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="slug">
        Slug
      </label>
      <input class="appearance-none block w-full bg-gray-200 text-gray-700 border <?php echo isFieldPresent($errors, 'slug') ? ' border-red-500' : 'border-gray-200' ?> rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="slug" name="slug" type="text" placeholder="slug" value="<?php echo isset($id) ? getFormValue('slug', $updateData, $post['slug']) : getFormValue('slug', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'slug');
      
      ?>
    </div>
    <div class="w-full md:w-1/3 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="url">
        URL
      </label>
      <input class="appearance-none block w-full bg-gray-200 text-gray-700 border <?php echo isFieldPresent($errors, 'url') ? ' border-red-500' : 'border-gray-200' ?> rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="url" name="url" type="text" placeholder="https://images..." value="<?php echo isset($id) ? getFormValue('url', $updateData, $post['url']) : getFormValue('url', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'url');
      
      ?>
    </div>
    <div class="w-full md:w-1/3 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="avatar">
        Avatar
      </label>
      <input class="appearance-none block w-full bg-gray-200 text-gray-700 border <?php echo isFieldPresent($errors, 'avatar') ? ' border-red-500' : 'border-gray-200' ?> rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="avatar" name="avatar" type="text" placeholder="https://images..." value="<?php echo isset($id) ? getFormValue('avatar', $updateData, $post['avatar']) : getFormValue('avatar', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'avatar');
      
      ?>
    </div>
  </div>
  <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-red-500 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white" id="created_at" name="created_at" type="hidden" value="<?php echo isset($id) ? getFormValue('created_at', $updateData, $post['created_at']) : date('d.m.Y H:i:s', time())?>">
  <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-red-500 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white" id="modified_at" name="modified_at" type="hidden" value="<?php echo date('d.m.Y H:i:s', time())?>">
  <div class="w-full flex justify-center -mx-3 mt-15 mb-6">
    <div class="shadow bg-green-500 hover:bg-green-400 focus:shadow-outline focus:outline-none text-white font-bold py-2 px-4 mr-15 rounded">
      <button class="hover:cursor-pointer" type="submit">
        Confirmar
      </button>
    </div>
    <div class="shadow bg-yellow-500 hover:bg-yellow-400 hover:cursor-pointer focus:shadow-outline focus:outline-none text-white font-bold py-2 px-4 rounded"">
      <a class="hover:cursor-pointer" href=<?php echo isset($id) ? '/post/'. $id : '/' ?>>
        Regresar
      </a>
    </div>
    <?php 
    
    if (isset($id)):
    
    ?>
    <div class="shadow bg-red-500 hover:bg-red-400 hover:cursor-pointer focus:shadow-outline focus:outline-none text-white font-bold py-2 px-4 ml-15 rounded">
      <a class="hover:cursor-pointer" href=<?php echo '/post/'. $id . '/delete' ?>>
        Eliminar
      </a>
    </div>
    
    <?php endif; ?>
  </div>
</form>
    
  </div>
</div>