<?php

declare(strict_types=1);

namespace MyApp\Web;

use MyApp\App\App;
use MyApp\Core\services\ServiceContainer;
use MyApp\Core\services\DbServiceProvider;
use MyApp\Core\services\RouteServiceProvider;

ServiceContainer::setService(DbServiceProvider::class, [DbServiceProvider::class, 'register']);
ServiceContainer::setService(RouteServiceProvider::class, [RouteServiceProvider::class, 'register']);

App::register(new ServiceContainer());