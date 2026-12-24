<?php


return [

    /*
    |--------------------------------------------------------------------------
    | Admin Email
    |--------------------------------------------------------------------------
    |
    | This value is the email of your application admin, which will be used when the
    | framework needs to place the application's admin email in a notification or
    | other UI elements where an application admin email needs to be displayed.
    |
    */
    'email' => env('ADMIN_EMAIL', ' '),
    'password' => env('ADMIN_PASSWORD', ' '),
    'login_path' => env('ADMIN_LOGIN_PATH', ' '),
];
