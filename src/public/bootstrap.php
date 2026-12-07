<?php

declare(strict_types=1);

namespace MyApp\Web;

use MyApp\App\App;
use MyApp\Core\services\ServiceContainer;
use MyApp\Core\services\DbServiceProvider;

ServiceContainer::setService(DbServiceProvider::class, [DbServiceProvider::class, 'register']);

App::register(new ServiceContainer());