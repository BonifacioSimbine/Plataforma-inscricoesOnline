<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->user_role !== 'admin') {
            abort(403, 'Acesso negado. Apenas administradores.');
        }

        return $next($request);
    }
}
