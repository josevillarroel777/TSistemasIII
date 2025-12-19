<?php

namespace App\Providers;

use App\Models\ParamUserRol;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Las políticas de autorización para los modelos.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Registrar los servicios de autorización.
     */
    public function boot(): void
    {
        // Gate para ver el módulo Productos
        Gate::define('ver-pasajeros', function ($user) {
            $roles = ParamUserRol::where('id_user', $user->id)
                ->where('estado', 1)
                ->pluck('id_rol')
                ->toArray();
            // Solo si tiene el rol ID 4 (admin_productos)
            return in_array(2, $roles);
        });

        // Gate para ver el módulo Clientes
        Gate::define('ver-conductores', function ($user) {
            $roles = ParamUserRol::where('id_user', $user->id)
                ->where('estado', 1)
                ->pluck('id_rol')
                ->toArray();
            // Solo si tiene el rol ID 5 (admin_clientes)
            return in_array(1, $roles);
        });
    }
}
