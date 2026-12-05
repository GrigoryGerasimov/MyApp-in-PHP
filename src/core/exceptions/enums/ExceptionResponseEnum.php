<?php

declare(strict_types=1);

namespace MyApp\Core\exceptions\enums;

enum ExceptionResponseEnum: string
{
    case POST_CREATION_FAILED = 'Publicación no fue creada';
    case DATA_ARRAY_EMPTY = 'Colección de datos vacía';
    case POSTS_MISSING = 'No hay publicaciones';
    case SERVER_CONNECTION_ERROR = 'Problemas con conexión, inténtelo de nuevo más tarde';
    case POST_ACTION_FAILED = 'Publicación con ID :postId: no fue :postAction:';

    public static function postNotFound(string $postid): string
    {
        return str_replace([':postId:', ':postAction:'], [$postid, 'encontrada'], self::POST_ACTION_FAILED->value);
    }
    
    public static function postNotUpdated(string $postid): string
    {
        return str_replace([':postId:', ':postAction:'], [$postid, 'actualizada'], self::POST_ACTION_FAILED->value);
    }
    
    public static function postNotDeleted(string $postid): string
    {
        return str_replace([':postId:', ':postAction:'], [$postid, 'eliminada'], self::POST_ACTION_FAILED->value);
    }
}