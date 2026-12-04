<?php

declare(strict_types=1);

namespace MyApp\App\core\exceptions\enums;

enum ExceptionResponseEnum: string
{
    case POST_CREATION_FAILED = 'Publicación no fue creada';
    case DATA_ARRAY_EMPTY = 'Colección de datos vacía';
    case POSTS_MISSING = 'No hay publicaciones';
    case SERVER_CONNECTION_ERROR = 'Problemas con conexión, inténtelo de nuevo más tarde';
    case POST_ACTION_FAILED = 'Publicación con ID :postId: no fue :postAction:';

    public static function postNotFound(string $postId): string
    {
        return str_replace([':postId:', ':postAction:'], [$postId, 'encontrada'], self::POST_ACTION_FAILED->value);
    }
    
    public static function postNotUpdated(string $postId): string
    {
        return str_replace([':postId:', ':postAction:'], [$postId, 'actualizada'], self::POST_ACTION_FAILED->value);
    }
    
    public static function postNotDeleted(string $postId): string
    {
        return str_replace([':postId:', ':postAction:'], [$postId, 'eliminada'], self::POST_ACTION_FAILED->value);
    }
}