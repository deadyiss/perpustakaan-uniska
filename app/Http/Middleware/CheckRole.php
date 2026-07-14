<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || $request->user()->level !== $role) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk ' . $role . '.');
        }

        return $next($request);
    }
}
