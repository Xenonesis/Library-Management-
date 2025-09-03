<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Add specific cookies that should not be encrypted
        // 'cookie_name',
    ];
    
    /**
     * Indicates if cookies should be encrypted.
     *
     * @var bool
     */
    protected $encrypt = true;
}
