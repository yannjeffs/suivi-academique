<?php
return [
    'paths' => ['api/*', 'salles', 'niveaux', 'salles/pdf/download', 'salles/pdf/view', 'sanctum/csrf-token'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:4200'
    ],

    'allowed_origins_patters' => [],

    'allowed_headers' => ['*'],
    'exposed_headers' => ['Content-Disposition'],
    'supports_credentials' => true
];
