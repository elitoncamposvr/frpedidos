<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();

        if (! $user){
            abort(403, 'Acesso negado!');
        }

        if (is_null($roles)){
            abort(403, 'Acesso negado!');
        }

        $allowed = array_map('trim', explode(',', $roles));

        if (! in_array($user->role, $allowed, true)){
            abort(403, 'Acesso negado!');
        }

        return $next($request);
    }
}
