<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ParamUserRol;
use App\Models\ParamRol;

class ConductorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // 🔧 ID del rol permitido para este middleware (admin_clientes = 5)
        $rolId = 1;
        if (!Auth::check()) {
            return redirect('/login');
        }

        $idUser = Auth::id(); 
        // 🔍 Verifica si el usuario logueado tiene el rol con ese ID
        $tieneRol = ParamUserRol::where('id_user', $idUser)
        ->where('id_rol', $rolId) 
        ->where('estado', 1)
        ->exists();

        if (!$tieneRol) {
            abort(403, 'Acceso denegado al módulo de Conductores.');
        }
        return $next($request);
    }
}
