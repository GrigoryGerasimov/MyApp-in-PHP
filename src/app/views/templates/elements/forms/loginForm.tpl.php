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
        Nombre de usuario <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'username') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="username" name="username" type="text" placeholder="tu nombre de usuario" value="<?php getFormValue('username', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'username');
      
      ?>
    </div>
    <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="password">
        Contraseña <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'password') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="password" name="password" type="password" placeholder="*******************" value="<?php echo getFormValue('password', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'password');
      
      ?>
    </div>
  </div>
  <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-red-500 rounded-2xl py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white" id="created_at" name="created_at" type="hidden" value="<?php echo date('d.m.Y H:i:s', time())?>">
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