<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Auth;
use App\Models\ParamUserRol;

class FilamentOnlyRolAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si el usuario no está autenticado, dejar que el middleware Authenticate lo maneje
        if (! Auth::check()) {
            return $next($request);
        }
            $user = Auth::user();
            // Buscar el registro de rol del usuario
            $userRol = ParamUserRol::where('id_user', $user->id)->first();
            // Validar si existe un registro y si el rol no es 2
            if (! $userRol || (int) $userRol->id_rol !== 3) {
                // Puedes mostrar un mensaje o redirigir a otra ruta 
                abort(403, 'No tienes permiso para acceder al panel de administración.');
            }
        return $next($request);
    }
}
