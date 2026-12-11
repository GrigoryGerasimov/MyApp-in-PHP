<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions\enums;

enum PostsExceptionResponseEnum: string
{
    case DATA_ARRAY_EMPTY = 'colección de datos vacía';
    case SERVER_CONNECTION_ERROR = 'problemas con conexión, inténtelo de nuevo más tarde';
    case POSTS_MISSING = 'no hay publicaciones';
    case POST_ACTION_FAILED = 'la publicación no fue :postAction:';
    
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