<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions\enums;

enum PostsExceptionResponseEnum: string
{
    case DATA_ARRAY_EMPTY = 'Colección de datos vacía';
    case SERVER_CONNECTION_ERROR = 'Problemas con conexión, inténtelo de nuevo más tarde';
    case POSTS_MISSING = 'No hay publicaciones';
    case POST_ACTION_FAILED = 'Publicación no fue :postAction:';
    
    public static function postNotCreated(): string
    {
        return str_replace(':postAction:', 'encontrada', self::POST_ACTION_FAILED->value);
    }

    public static function postNotFound(): string
    {
        return str_replace(':postAction:', 'encontrada', self::POST_ACTION_FAILED->value);
    }
    
    public static function postNotUpdated(): string
    {
        return str_replace(':postAction:', 'actualizada', self::POST_ACTION_FAILED->value);
    }
    
    public static function postNotDeleted(): string
    {
        return str_replace(':postAction:', 'eliminada', self::POST_ACTION_FAILED->value);
    }
}