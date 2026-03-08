<?php

namespace App\Middleware;

use App\Services\AuthService;

class AuthMiddleware
{
    public static function handle()
    {
        return AuthService::authenticate();
    }
}