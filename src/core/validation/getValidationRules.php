<?php

declare(strict_types=1);

namespace MyApp\Core\validation;

function getValidationRules()
{
    define('MAX_FILE_SIZE', 3_145_728);
    
    return [
        'posts' => [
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
            ],
            'avatar' => [
                'ext' => 'png|jpg|jpeg|gif',
                'type' => ['image/png', 'image/jpeg', 'image/gif', 'image/avif', 'image/apng'],
                'size' => MAX_FILE_SIZE
            ]
        ],
        'users' => [
            'role' => [],
            'username' => [
                'min' => 1,
                'max' => 255,
                'unique' => 'username'
            ],
            'password' => [
                'min' => 8,
                'max' => 50,
                'pattern' => '#^\S*(?=\S{8,})(?=\S*[a-z])(?=\S*[A-Z])(?=\S*[\d])(?=\S*[\W])\S*$#'
            ],
            'password_repeat' => [
                'min' => 8,
                'max' => 50,
                'pattern' => '#^\S*(?=\S{8,})(?=\S*[a-z])(?=\S*[A-Z])(?=\S*[\d])(?=\S*[\W])\S*$#',
            ],
            'firstname' => [
                'min' => 1,
                'max' => 255
            ],
            'lastname' => [
                'min' => 1,
                'max' => 255
            ],
            'email' => [
                'email' => FILTER_VALIDATE_EMAIL,
                'unique' => 'email'
            ],
            'phone' => [
                'pattern' => '#^[0-9]{3}-[0-9]{3}-[0-9]{2}-[0-9]{2}$#',
                'unique' => 'phone'
            ],
            'birthdate' => [
                'age' => 18
            ]
        ],
        'auth' => [
            'role' => [],
            'username' => [
                'min' => 1,
                'max' => 255
            ],
            'password' => [
                'min' => 8,
                'max' => 50,
                'pattern' => '#^\S*(?=\S{8,})(?=\S*[a-z])(?=\S*[A-Z])(?=\S*[\d])(?=\S*[\W])\S*$#'
            ],
            'password_repeat' => [
                'min' => 8,
                'max' => 50,
                'pattern' => '#^\S*(?=\S{8,})(?=\S*[a-z])(?=\S*[A-Z])(?=\S*[\d])(?=\S*[\W])\S*$#',
            ],
            'firstname' => [
                'min' => 1,
                'max' => 255
            ],
            'lastname' => [
                'min' => 1,
                'max' => 255
            ],
            'email' => [
                'email' => FILTER_VALIDATE_EMAIL
            ],
            'phone' => [
                'pattern' => '#^[0-9]{3}-[0-9]{3}-[0-9]{2}-[0-9]{2}$#'
            ],
            'birthdate' => [
                'age' => 18
            ]
        ]
    ];
};