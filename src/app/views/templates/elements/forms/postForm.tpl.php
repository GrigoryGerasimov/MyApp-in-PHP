<?php

declare(strict_types=1);

namespace MyApp\Views\templates\elements\forms;

use function MyApp\Core\utils\isFieldPresent;
use function MyApp\Core\utils\showErrorBlock;
use function MyApp\Core\utils\getFormValue;
use function MyApp\Core\middleware\checkAuth;
use function MyApp\Core\utils\getUniqueId;

$authUser = checkAuth();
if ($authUser) {
    $authUserFullName = $authUser['firstname'] . ' ' . $authUser['secondname'] . ' ' . $authUser['lastname'] . ' ' . $authUser['second_lastname'];
}

?>

<div class="w-full">
  <div class="shadow-lg lg:border-gray-400 bg-gray-200 rounded py-10 px-8 flex flex-col justify-between leading-normal">
<form class="w-full" name='post-form' action='' method='POST' enctype='multipart/form-data'>
    <div class="flex mb-6 text-gray-700 text-xl font-bold mb-2">
    <h1><?php echo isset($id) ? "Editar publicación $id" : 'Crear nueva publicación' ?></h1>
    </div>
    <div class="flex flex-wrap -mx-3 mb-6">
    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-red-500 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white" id="id" name="id" type="hidden" value="<?php echo isset($id) ? $id : getUniqueId()?>">
    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="title">
        Título de la publicación <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'title') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="title" name="title" type="text" placeholder="título de tu post" value="<?php echo isset($id) ? getFormValue('title', $updateData, $post['title']) : getFormValue('title', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'title');
      
      ?>
    </div>
    <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="author">
        Nombre del Autor <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'author') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="author" name="author" type="text" placeholder="tu nombre completo" value="<?php echo isset($authUserFullName) ? $authUserFullName : (isset($id) ? getFormValue('author', $updateData, $post['author']) : getFormValue('author', $_POST)) ?>">
      <?php 
      
      showErrorBlock($errors, 'author');
      
      ?>
    </div>
  </div>
  <div class="flex flex-wrap -mx-3 mb-6">
    <div class="w-full px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="content">
        Contenido <span class="text-red-500">*</span>
      </label>
      <textarea class="appearance-none block w-full h-full min-h-[100px] bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'content') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="content" name="content" placeholder="tu nueva publicación"><?php echo isset($id) ? getFormValue('content', $updateData, $post['content']) : getFormValue('content', $_POST) ?></textarea>
      <?php 
      
      showErrorBlock($errors, 'content');
      
      ?>
    </div>
  </div>
  <div class="flex flex-wrap -mx-3 my-20">
    <div class="w-full md:w-1/3 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="slug">
        Slug <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'slug') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="slug" name="slug" type="text" placeholder="slug" value="<?php echo isset($id) ? getFormValue('slug', $updateData, $post['slug']) : getFormValue('slug', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'slug');
      
      ?>
    </div>
    <div class="w-full md:w-1/3 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="url">
        URL
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'url') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="url" name="url" type="text" placeholder="https://images..." value="<?php echo isset($id) ? getFormValue('url', $updateData, $post['url']) : getFormValue('url', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'url');
      
      ?>
    </div>
    <div class="w-full md:w-1/3 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="avatar">
        Avatar
      </label>
      <input class="cursor-pointer appearance-none block w-full bg-white text-gray-400 border <?php echo isFieldPresent($errors, 'avatar') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" aria-describedby="avatar_file_help" id="avatar" name="avatar" type="file">
      <p class="mt-2 text-gray-700 text-xs font-bold" id="avatar_file_help">PNG, JPG o GIF (max. 3Mb)</p>
      <?php 
      
      showErrorBlock($errors, 'avatar');
      
      ?>
    </div>
  </div>
  <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-red-500 rounded-2xl py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white" id="created_at" name="created_at" type="hidden" value="<?php echo isset($id) ? getFormValue('created_at', $updateData, $post['created_at']) : date('d.m.Y H:i:s', time())?>">
  <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-red-500 rounded-2xl py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white" id="modified_at" name="modified_at" type="hidden" value="<?php echo date('d.m.Y H:i:s', time())?>">
  <div class="w-full flex flex-col justify-center mt-15 mb-4">
      <button class="w-full shadow bg-green-700 hover:bg-green-500 focus:shadow-outline focus:outline-none text-white uppercase text-xs font-bold py-3 mb-4 rounded-2xl hover:cursor-pointer" type="submit">
        Confirmar
      </button>
      <a class="w-full shadow bg-yellow-700 hover:bg-yellow-500 hover:cursor-pointer focus:shadow-outline focus:outline-none text-white text-center uppercase text-xs font-bold py-3 rounded-2xl hover:cursor-pointer" href=<?php echo isset($id) ? '/post/'. $id : '/' ?>>
        Regresar
      </a>
  </div>
</form>

    <?php 
    
    if (isset($id)):
    
    ?>
    <form name="post-delete" action="<?php echo '/post/' . $id . '/delete' ?>" method="POST">
      <button class="w-full shadow bg-red-700 hover:bg-red-500 hover:cursor-pointer focus:shadow-outline focus:outline-none text-white uppercase text-xs font-bold py-3 rounded-2xl hover:cursor-pointer" type="submit">
        Eliminar
      </button>
    </form>
    <?php endif; ?>
    
  </div>
</div>