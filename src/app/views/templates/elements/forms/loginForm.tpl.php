<?php

declare(strict_types=1);

namespace MyApp\Views\templates\elements\forms;

use function MyApp\Core\utils\isFieldPresent;
use function MyApp\Core\utils\showErrorBlock;
use function MyApp\Core\utils\getFormValue;

?>

<div class="w-full">
  <div class="shadow-lg lg:border-gray-400 bg-gray-200 rounded py-10 px-8 flex flex-col justify-between leading-normal">
<form class="w-full" name='post-form' action='' method='POST' enctype='x-www-form-urlencoded'>
    <div class="flex mb-6 text-gray-700 text-xl font-bold mb-2">
    <h1><?php echo 'Iniciar sesión' ?></h1>
    </div>
    <div class="flex flex-wrap -mx-3 mb-6">
    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-red-500 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white" id="id" name="id" type="hidden" value="<?php echo isset($id) ? $id : mb_substr(string: uniqid('id_', true), start: strpos(uniqid('id_', true), '.') + 1, encoding: 'UTF-8')?>">
    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="title">
        Nombre de usuario
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'title') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="title" name="title" type="text" placeholder="tu nombre de usuario" value="<?php echo isset($id) ? getFormValue('title', $updateData, $post['title']) : getFormValue('title', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'title');
      
      ?>
    </div>
    <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="author">
        Contraseña
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'author') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="author" name="author" type="text" placeholder="tu contraseña" value="<?php echo isset($id) ? getFormValue('author', $updateData, $post['author']) : getFormValue('author', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'author');
      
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
  </div>
</div>