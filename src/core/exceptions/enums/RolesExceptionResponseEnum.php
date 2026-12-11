<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions\enums;

enum RolesExceptionResponseEnum: string
{
    case DATA_ARRAY_EMPTY = 'colección de datos vacía';
    case SERVER_CONNECTION_ERROR = 'problemas con conexión, inténtelo de nuevo más tarde';
    case ROLES_MISSING = 'no hay roles';
    case ROLE_ACTION_FAILED = 'el rol no fue :roleAction:';
    
    public static function roleNotCreated(): string
    {
        return str_replace(':roleAction:', 'encontrado', self::ROLE_ACTION_FAILED->value);
    }
    
    public static function roleNotFound(): string
    {
        return str_replace(':roleAction:', 'encontrado', self::ROLE_ACTION_FAILED->value);
    }
    
    public static function roleNotUpdated(): string
    {
        return str_replace(':roleAction:', 'actualizado', self::ROLE_ACTION_FAILED->value);
    }
    
    public static function roleNotDeleted(): string
    {
        return str_replace(':roleAction:', 'eliminado', self::ROLE_ACTION_FAILED->value);
    }
}