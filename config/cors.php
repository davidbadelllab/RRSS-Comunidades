<?php

return [
   /*
   |--------------------------------------------------------------------------
   | Cross-Origin Resource Sharing (CORS) Configuration
   |--------------------------------------------------------------------------
   |
   | Here you may configure your settings for cross-origin resource sharing
   | or "CORS". This determines what cross-origin operations may execute
   | in web browsers. You are free to adjust these settings as needed.
   |
   */

   'paths' => ['*', 'api/*', 'sanctum/csrf-cookie', 'login', 'logout', 'register'],

   'allowed_methods' => ['*'],

   'allowed_origins' => ['*'],

   'allowed_origins_patterns' => [],

   'allowed_headers' => [
       'X-Requested-With',
       'Content-Type',
       'X-Token-Auth',
       'Authorization',
       'Origin',
       'Accept',
   ],

   'exposed_headers' => [
       'Cache-Control',
       'Content-Language',
       'Content-Type',
       'Expires',
       'Last-Modified',
       'Pragma',
   ],

   'max_age' => 0,

   'supports_credentials' => true,

   /*
    |--------------------------------------------------------------------------
    | CORS Path Patterns
    |--------------------------------------------------------------------------
    |
    | You can enable CORS for specific patterns. For example:
    | CORS will be enabled in Production for all domains listed in the 'allowed_cors_origins' array.
    |
    */

   'allowed_cors_origins' => [
       'http://localhost:8000',
       'http://localhost:19006', // Para Expo
       'http://localhost:19000',
       'http://localhost:19001',
       'http://localhost:19002',
       'http://10.0.2.2:8000',   // Para emulador Android
       'http://10.0.2.2:19006',
       'http://10.0.2.2:19000',
       'http://10.0.2.2:19001',
       'http://10.0.2.2:19002',
   ],
];
