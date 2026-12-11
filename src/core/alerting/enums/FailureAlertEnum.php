<?php

declare(strict_types=1);

namespace MyApp\Core\alerting\enums;

enum FailureAlertEnum: string
{
    case UNAUTHENTICATED = 'sólo usuarios autorizados pueden acceder a esta sección';
    case UNAUTHORIZED = 'desafortunadamente no estás autorizad@ para acceder a esta sección';
    case ACCESS_ROLE_MISSING = 'desafortunadamente no tienes suficiente nivel de acceso para acudir a esta sección';
}