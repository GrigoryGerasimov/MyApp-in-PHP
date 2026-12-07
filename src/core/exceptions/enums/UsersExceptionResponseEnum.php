<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions\enums;

enum UsersExceptionResponseEnum: string
{
    case DATA_ARRAY_EMPTY = 'Colección de datos vacía';
    case SERVER_CONNECTION_ERROR = 'Problemas con conexión, inténtelo de nuevo más tarde';
    case USERS_MISSING = 'No hay usuarios';
    case USER_CREATION_FAILED = 'Usuario no fue creado';
    case USER_ACTION_FAILED = 'Usuario con ID :postId: no fue :postAction:';
    
    public static function userNotFound(string $userid): string
    {
        return str_replace([':postId:', ':postAction:'], [$userid, 'encontrado'], self::USER_ACTION_FAILED->value);
    }
    
    public static function userNotUpdated(string $userid): string
    {
        return str_replace([':postId:', ':postAction:'], [$userid, 'actualizado'], self::USER_ACTION_FAILED->value);
    }
    
    public static function userNotDeleted(string $userid): string
    {
        return str_replace([':postId:', ':postAction:'], [$userid, 'eliminado'], self::USER_ACTION_FAILED->value);
    }
}