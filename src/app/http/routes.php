<?php


declare(strict_types=1);

use MyApp\App\core\exceptions\PageNotFoundException;
use MyApp\App\core\exceptions\GenericClientException;


error_reporting(E_ALL);

function getRoute(object $controller, string $uri, ?string $uriId = null)
{
    try {
        
        getRoutesList($controller, $uri, $uriId);
        
    } catch (\UnhandledMatchError $err) {
        
        throw new PageNotFoundException('Page not found');
        
    } catch (\Throwable $err) {
        
        throw new GenericClientException($err->getMessage());
        
    }
}

function getRoutesList(object $controller, string $uri, ?string $uriId = null): void
{
    match($uri) {
        
        '' => $controller->showAll(),
        
        'about' => require_once VIEWS.'/templates/about.tpl.php',
        
        'post/create' => $controller->create(),
        
        "post/$uriId/edit" => $controller->edit($uriId),
        
        "post/$uriId/delete" => $controller->destroy($uriId),
        
        "post/$uriId" => $controller->showById($uriId)
        
    };
}

