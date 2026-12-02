<?php


declare(strict_type=1);

error_reporting(E_ALL);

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