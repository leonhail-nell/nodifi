<?php

return [
    /*
    |--------------------------------------------------------------------------
    | CONFIG USE MAINLY FOR NODIFI EXPORT AND IMPORT COMMAND
    |--------------------------------------------------------------------------
    |
    */
    'environment'    => env('APP_ENV'),
    'db_prefix'       => env('TENANT_DATABASE_PREFIX'),
    'driver'         => env('DB_CONNECTION'),
    'limit'          => 200,
    'path'           => join(DIRECTORY_SEPARATOR, [storage_path(), 'tenant', '{domain}', 'database', 'exports'] ),
    'password'       => env('DB_PASSWORD') ,
    'username'       => env('DB_USERNAME'),
    'host'           => env('DB_HOST'),
    'script_timeout' => 999999999

];


