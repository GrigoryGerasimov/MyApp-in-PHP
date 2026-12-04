<?php

declare(strict_types=1);

namespace MyApp\Core\validation;

function getValidationRules()
{
    return [
        
        'title' => [
            'min' => 1,
            'max' => 255
        ],
        
        'author' => [
            'min' => 1,
            'max' => 255
        ],
        
        'content' => [
            'min' => 1
        ],
        
        'slug' => [
            'min' => 1,
            'max' => 50
        ]
    ];
};