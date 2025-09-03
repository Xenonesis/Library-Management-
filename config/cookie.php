<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cookies Encryption
    |--------------------------------------------------------------------------
    |
    | By default, Laravel encrypts cookies to prevent tampering. You can
    | disable this for specific cookies or entirely if needed.
    |
    */

    'encrypt' => true,

    /*
    |--------------------------------------------------------------------------
    | Cookies to Exclude from Encryption
    |--------------------------------------------------------------------------
    |
    | Here you can specify cookie names that should not be encrypted.
    |
    */

    'except' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Cookie Path
    |--------------------------------------------------------------------------
    |
    | The path for which the cookie will be available.
    |
    */

    'path' => '/',

    /*
    |--------------------------------------------------------------------------
    | Cookie Domain
    |--------------------------------------------------------------------------
    |
    | The domain for which the cookie will be available.
    |
    */

    'domain' => null,

    /*
    |--------------------------------------------------------------------------
    | Secure Cookies
    |--------------------------------------------------------------------------
    |
    | Whether cookies should only be sent over HTTPS.
    |
    */

    'secure' => null,

    /*
    |--------------------------------------------------------------------------
    | HTTP Only Cookies
    |--------------------------------------------------------------------------
    |
    | Whether cookies should only be accessible through HTTP.
    |
    */

    'http_only' => true,

    /*
    |--------------------------------------------------------------------------
    | Same-Site Cookies
    |--------------------------------------------------------------------------
    |
    | Whether cookies should be restricted to first-party or same-site context.
    |
    */

    'same_site' => 'lax',
];
