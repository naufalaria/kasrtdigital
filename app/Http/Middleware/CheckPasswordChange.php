<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPasswordChange
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->wajib_ganti_password) {
            if (! $request->routeIs('password.change*', 'logout')) {
                return redirect()->route('password.change.form')
                    ->with('warning', 'Anda wajib mengganti password sementara sebelum melanjutkan.');
            }
        }

        return $next($request);
    }
}
