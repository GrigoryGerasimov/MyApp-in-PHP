<?php 

declare(strict_types=1);

namespace MyApp\Views\templates\elements;

use function MyApp\Core\middleware\checkAuth;

$authUser = checkAuth();
$aboutUs = array(
    [
        'title' => 'Acerca de nosotros',
        'path' => '/about'
    ]
);
$newPost = array(
    [
    'title' => 'Neuva publicación',
    'path' => '/post/create'
        
    ]
);
$navHeader = !is_null($authUser) ? array_merge($aboutUs, $newPost) : $aboutUs;
$authHeader = is_null($authUser) ? array(
    [
        'title' => 'Iniciar sesión',
        'path' => '/auth/login'
    ],
    [
        'title' => 'Crear una cuenta',
        'path' => '/auth/register'
    ]
) : array(
    [
        'title' => 'Bienvenidos, ' . $authUser['firstname'] . ' ' . $authUser['secondname'] . ' ' . $authUser['lastname'] . ' ' . $authUser['second_lastname'],
        'path' => '/user/profile'
    ],
    [
        'title' => 'Cerrar sesión',
        'path' => '/auth/logout'
    ]
);

?>

<nav class="flex items-center justify-between flex-wrap bg-gray-600 p-6">
  <div class="flex items-center flex-shrink-0 text-white mr-6">
    <span class="font-semibold text-xl tracking-tight"><a href="<?php echo '/' ?>">MyApp</a></span>
  </div>
  <div class="block lg:hidden">
    <button id="nav-btn" class="group inline-flex w-8 h-8 text-slate-800 bg-white text-center items-center justify-center rounded 
    hover:cursor-pointer shadow-[0_1px_0_theme(colors.slate.950/.04),0_1px_2px_theme(colors.slate.950/.12),inset_0_-2px_0_theme(colors.slate.950/.04)] hover:shadow-[0_1px_0_theme(colors.slate.950/.04),0_4px_8px_theme(colors.slate.950/.12),inset_0_-2px_0_theme(colors.slate.950/.04)] transition" 
    aria-pressed="false" onclick="this.setAttribute('aria-pressed', !(this.getAttribute('aria-pressed') === 'true'))">
    <span class="sr-only">Menu</span>
    <svg class="w-4 h-4 fill-current pointer-events-none" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
        <rect class="origin-center -translate-y-[5px] translate-x-[7px] transition-all duration-300 ease-[cubic-bezier(.5,.85,.25,1.1)] 
        group-[[aria-pressed=true]]:translate-x-0 group-[[aria-pressed=true]]:translate-y-0 group-[[aria-pressed=true]]:rotate-[315deg]" y="7" width="9" height="2" rx="1"></rect>
        <rect class="origin-center transition-all duration-300 ease-[cubic-bezier(.5,.85,.25,1.8)] group-[[aria-pressed=true]]:rotate-45" y="7" width="16" height="2" rx="1"></rect>
        <rect class="origin-center translate-y-[5px] transition-all duration-300 ease-[cubic-bezier(.5,.85,.25,1.1)] 
        group-[[aria-pressed=true]]:translate-y-0 group-[[aria-pressed=true]]:rotate-[135deg]" y="7" width="9" height="2" rx="1"></rect>
    </svg>
</button>
  </div>
  <div id="nav-menu" class="w-full block hidden flex-grow lg:flex lg:items-center lg:w-auto">
    <div class="text-sm lg:flex-grow">
    
    <?php 
    
    foreach($navHeader as $navItem){
        if (!empty($navItem)) {
            include 'navItem.tpl.php';
        }
    }
    
    ?>
      
    </div>
    <div class="text-sm">
    
    <?php 
    
    foreach($authHeader as $authItem){
        if (!empty($authItem)) {
            include 'authItem.tpl.php';
        }
    }
    
    ?>
    
    </div>
  </div>
</nav>