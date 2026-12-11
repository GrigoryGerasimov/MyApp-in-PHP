<?php

declare(strict_types=1);

namespace MyApp\Core\alerting\enums;

enum SuccessAlertEnum: string
{
    case LOGIN = 'sesión iniciada exitosamente';
    case POST_ACTION = 'publicación ha sido :action: exitosamente';
    case USER_ACTION = 'nuevo usuario ha sido :action: exitosamente';
    
    public static function postCreated(): string
    {
        return str_replace(':action:', 'creada', self::POST_ACTION->value);
    }
    
    public static function postUpdated(): string
    {
        return str_replace(':action:', 'actualizada', self::POST_ACTION->value);
    }
    
    public static function postDeleted(): string
    {
        return str_replace(':action:', 'eliminada', self::POST_ACTION->value);
    }
    
    public static function userCreated(): string
    {
        return str_replace(':action:', 'creado', self::USER_ACTION->value);
    }
    
    public static function userRegistered(): string
    {
        return str_replace(':action:', 'registrado', self::USER_ACTION->value);
    }
}