<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PinAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('pin_authenticated')) {
            return redirect()->route('login.pin')->withErrors([
                'pin' => 'Silakan masukkan PIN untuk mengakses halaman ini.'
            ]);
        }

        return $next($request);
    }
}
