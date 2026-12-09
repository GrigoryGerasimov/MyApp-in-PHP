<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions\enums;

enum UsersExceptionResponseEnum: string
{
    case DATA_ARRAY_EMPTY = 'Colección de datos vacía';
    case SERVER_CONNECTION_ERROR = 'Problemas con conexión, inténtelo de nuevo más tarde';
    case USERS_MISSING = 'No hay usuarios';
    case USER_ACTION_FAILED = 'Usuario no fue :userAction:';
    
    public static function userNotCreated(): string
    {
        return str_replace(':userAction:', 'creado', self::USER_ACTION_FAILED->value);
    }
    
    public static function userNotFound(): string
    {
        return str_replace(':userAction:', 'encontrado', self::USER_ACTION_FAILED->value);
    }
    
    public static function userNotUpdated(): string
    {
        return str_replace(':userAction:', 'actualizado', self::USER_ACTION_FAILED->value);
    }
    
    public static function userNotDeleted(): string
    {
        return str_replace(':userAction:', 'eliminado', self::USER_ACTION_FAILED->value);
    }
}