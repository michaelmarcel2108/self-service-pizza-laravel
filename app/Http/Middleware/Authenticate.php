<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Tetap menjaga logika redirect untuk web
        return $request->expectsJson() ? null : route('login');
    }

    /**
     * Handle an unauthenticated user.
     * * KITA OVERRIDE method ini untuk memaksa guard 'sanctum' berjalan 
     * ketika request datang dari API.
     */
    protected function authenticate($request, array $guards)
    {
        // Jika request bukan API (expectsJson() == false), gunakan logika default Laravel
        if (!$request->expectsJson()) {
            parent::authenticate($request, $guards);
            return;
        }

        // Jika request adalah API, kita hanya mencoba guard 'sanctum'
        if (empty($guards)) {
            $guards = ['sanctum']; // Memaksa penggunaan guard sanctum
        }

        // Jalankan otentikasi
        foreach ($guards as $guard) {
            if ($this->auth->guard($guard)->check()) {
                return $this;
            }
        }
        
        // Jika otentikasi gagal, lempar exception. 
        // Ini adalah yang akan mengembalikan 401 Unauthorized.
        $this->unauthenticated($request, $guards);
    }
}
