<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions\enums;

enum RolesExceptionResponseEnum: string
{
    case DATA_ARRAY_EMPTY = 'Colección de datos vacía';
    case SERVER_CONNECTION_ERROR = 'Problemas con conexión, inténtelo de nuevo más tarde';
    case ROLES_MISSING = 'No hay roles';
    case ROLE_CREATION_FAILED = 'Rol no fue creado';
    case ROLE_ACTION_FAILED = 'Rol con ID :roleId: no fue :roleAction:';
    
    public static function roleNotFound(string $roleid): string
    {
        return str_replace([':roleId:', ':roleAction:'], [$roleid, 'encontrado'], self::ROLE_ACTION_FAILED->value);
    }
    
    public static function roleNotUpdated(string $roleid): string
    {
        return str_replace([':roleId:', ':roleAction:'], [$roleid, 'actualizado'], self::ROLE_ACTION_FAILED->value);
    }
    
    public static function roleNotDeleted(string $roleid): string
    {
        return str_replace([':roleId:', ':roleAction:'], [$roleid, 'eliminado'], self::ROLE_ACTION_FAILED->value);
    }
}