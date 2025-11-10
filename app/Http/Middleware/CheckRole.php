<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = Auth::user();

        if (method_exists($user, 'hasAnyRole')) {
            if ($user->hasAnyRole($roles)) {
                return $next($request);
            }
        } else {
            // Alternativa si no tienes un método hasAnyRole
            // Puedes adaptar esta lógica a la estructura de tu tabla de roles
            foreach ($roles as $role) {
                if ($user->rol === $role) { // Asume que el rol está en una columna 'rol'
                    return $next($request);
                }
            }
        }

        abort(403, 'Acceso no autorizado.');
    }
}