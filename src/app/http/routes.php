<?php

declare(strict_types=1);

namespace MyApp\Http;

use MyApp\Core\exceptions\GenericClientException;
use MyApp\Core\exceptions\PageNotFoundException;

function getRoute(object $controller, string $uri, ?string $uriid = null)
{
    try {
        getRoutesList($controller, $uri, $uriid);
    } catch (\UnhandledMatchError $err) {
        throw new PageNotFoundException('Página no existe');
    } catch (\Throwable $err) {
        throw new GenericClientException($err->getMessage());
    }
}

function getRoutesList(object $controller, string $uri, ?string $uriid = null): void
{
    match($uri) {
        '' => $controller->showAll(),
        'about' => require_once TPL . 'about.tpl.php',
        'post/create' => $controller->create(),
        "post/$uriid/edit" => $controller->edit($uriid),
        "post/$uriid/delete" => $controller->destroy($uriid),
        "post/$uriid" => $controller->showById($uriid)
    };
}

