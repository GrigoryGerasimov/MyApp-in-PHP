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
    <h1><?php echo 'Crear una cuenta' ?></h1>
    </div>
    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-red-500 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white" id="id" name="id" type="hidden" value="<?php echo mb_substr(string: uniqid('id_', true), start: strpos(uniqid('id_', true), '.') + 1, encoding: 'UTF-8')?>">
    <div class="flex flex-wrap -mx-3 mb-6">
 <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="username">
        Nombre de usuario <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'username') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="username" name="username" type="text" placeholder="tu nombre de usuario" value="<?php echo getFormValue('username', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'username');
      
      ?>
    </div>
    <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="role">
        Rol de usuario <span class="text-red-500">*</span>
      </label>
      <select class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'role') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="role" name="role">
      <option value="2">Moderador</option>
      <option selected value="3">Usuario</option>
      </select>
      <?php 
      
      showErrorBlock($errors, 'role');
      
      ?>
    </div>
  </div>
  <div class="flex flex-wrap -mx-3 mb-6">
  <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="password">
        Contraseña <span class="text-[9px]">(Mín. 8 caracteres, al menos una minúscula, una mayúscula, un dígito, un carácter especial)</span> <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'password') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="password" name="password" type="password" placeholder="***********************" value="<?php echo getFormValue('password', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'password');
      
      ?>
    </div>
    <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="password_repeat">
        Repetir Contraseña <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'password_repeat') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="password_repeat" name="password_repeat" type="password" placeholder="***********************" value="<?php echo getFormValue('password_repeat', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'password_repeat');
      
      ?>
    </div>
  </div>
    <div class="flex flex-wrap -mx-3 mb-6">
    
    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="firstname">
        Primer nombre <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'firstname') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="firstname" name="firstname" type="text" placeholder="tu primer nombre" value="<?php echo getFormValue('firstname', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'firstname');
      
      ?>
    </div>
    <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="secondname">
        Segundo nombre
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'secondname') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="secondname" name="secondname" type="text" placeholder="tu segundo nombre" value="<?php echo getFormValue('secondname', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'secondname');
      
      ?>
    </div>
  </div>
  <div class="flex flex-wrap -mx-3 mb-6">
    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="lastname">
        Primer apellido (paterno) <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'lastname') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="lastname" name="lastname" type="text" placeholder="tu primer apellido" value="<?php echo getFormValue('lastname', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'lastname');
      
      ?>
    </div>
    <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="second_lastname">
        Segundo apellido (materno)
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'second_lastname') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="second_lastname" name="second_lastname" type="text" placeholder="tu segundo apellido" value="<?php echo getFormValue('second_lastname', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'second_lastname');
      
      ?>
    </div>
  </div>
  <div class="flex flex-wrap -mx-3 mb-6">
    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="email">
        Correo electrónico <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'email') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="email" name="email" type="email" placeholder="tu@correo.com" value="<?php echo getFormValue('email', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'email');
      
      ?>
    </div>
    <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="phone">
        Teléfono (sin código del país) <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'phone') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="phone" name="phone" type="tel" placeholder="+52 XXX-XXX-XX-XX" value="<?php echo getFormValue('phone', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'phone');
      
      ?>
    </div>
  </div>
  <div class="flex flex-wrap -mx-3 mb-6">
    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="gender">
        Gender
      </label>
      <select class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'gender') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="gender" name="gender" >
      <option selected disabled>Elige tu gender</option>
      <option value="male">Hombre</option>
      <option value="female">Mujer</option>
      <option value="other">Otro</option>
      </select>
      <?php 
      
      showErrorBlock($errors, 'gender');
      
      ?>
    </div>
    <div class="w-full md:w-1/2 px-3">
      <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="birthdate">
        Fecha de nacimiento <span class="text-red-500">*</span>
      </label>
      <input class="appearance-none block w-full bg-white text-gray-700 border <?php echo isFieldPresent($errors, 'birthdate') ? ' border-red-500' : 'border-gray-200' ?> rounded-2xl py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="birthdate" name="birthdate" type="date" placeholder="tu fecha de nacimiento" value="<?php echo getFormValue('birthdate', $_POST) ?>">
      <?php 
      
      showErrorBlock($errors, 'birthdate');
      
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