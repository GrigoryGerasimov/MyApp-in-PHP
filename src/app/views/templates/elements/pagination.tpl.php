<?php

declare(strict_types=1);

namespace MyApp\Views\templates\elements;

use MyApp\Core\pagination\Paginator;

?>

<nav aria-label="Page navigation">
  <ul class="flex justify-center -space-x-px text-sm">
  <li>
      <a href="<?php echo '?page=' . 1 ?>" class="flex items-center <?php echo Paginator::isFirstPage() ? 'hidden' : '' ?> justify-center text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-gray-600 hover:text-white hover:bg-neutral-tertiary-medium hover:text-heading font-medium rounded-s-base text-sm w-9 h-9 focus:outline-none">
        <span class="sr-only">Inicio</span>
        <svg class="w-6 h-6 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m17 16-4-4 4-4m-6 8-4-4 4-4"/></svg>
      </a>
    </li>
    <li>
      <a href="<?php echo '?page=' . Paginator::getBackwardScrolling() ?>" class="flex items-center <?php echo Paginator::isFirstPage() ? 'hidden' : '' ?> justify-center text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-gray-600 hover:text-white hover:bg-neutral-tertiary-medium hover:text-heading font-medium rounded-s-base text-sm w-9 h-9 focus:outline-none">
        <span class="sr-only">Anterior</span>
        <svg class="w-4 h-4 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7"/></svg>
      </a>
    </li>
    
    
    
    
    
    <?php 
    
    for($pagesCount = 1; $pagesCount <= Paginator::getTotalPagesCount(); $pagesCount++) {
        
    ?>
    <li>
      <a href="<?php echo '?page=' . $pagesCount ?>" class="flex items-center justify-center text-body <?php echo Paginator::getCurrentPage() === $pagesCount ? 'bg-gray-600 text-white' : '' ?> bg-neutral-secondary-medium box-border border border-default-medium hover:bg-gray-600 hover:text-white hover:text-heading font-medium text-sm w-9 h-9 focus:outline-none"><?php echo $pagesCount ?></a>
    </li>
    
    <?php 
    
    }
    
    ?>
    <li>
      <a href="<?php echo '?page=' . Paginator::getForwardScrolling() ?>" class="flex items-center <?php echo Paginator::isLastPage() ? 'hidden' : '' ?> justify-center text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-gray-600 hover:text-white hover:bg-neutral-tertiary-medium hover:text-heading font-medium rounded-e-base text-sm w-9 h-9 focus:outline-none">
        <span class="sr-only">Siguiente</span>
        <svg class="w-4 h-4 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
      </a>
    </li>
    <li>
      <a href="<?php echo '?page=' . Paginator::getTotalPagesCount() ?>" class="flex items-center <?php echo Paginator::isLastPage() ? 'hidden' : '' ?> justify-center text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-gray-600 hover:text-white hover:bg-neutral-tertiary-medium hover:text-heading font-medium rounded-s-base text-sm w-9 h-9 focus:outline-none">
        <span class="sr-only">Fin</span>
        <svg class="w-6 h-6 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m7 16 4-4-4-4m6 8 4-4-4-4"/></svg>
      </a>
    </li>
  </ul>
</nav>