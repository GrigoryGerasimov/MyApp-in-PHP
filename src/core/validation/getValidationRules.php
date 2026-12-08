<?php

declare(strict_types=1);

namespace MyApp\Core\validation;

function getValidationRules()
{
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
            ]
        ],
        'users' => [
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
                'email' => true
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