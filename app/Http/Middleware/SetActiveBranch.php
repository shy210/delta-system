<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetActiveBranch
{
    /**
     * Establecer la sucursal activa del usuario.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        /*
         * Obtener las sucursales a las que el usuario
         * tiene acceso mediante la relación branch_user.
         */
        $sucursales = $user->branches()
            ->orderBy('nombre')
            ->get();

        /*
         * Los módulos que utilizan este middleware
         * necesitan una sucursal activa.
         */
        if ($sucursales->isEmpty()) {
            return redirect()
                ->route('dashboard')
                ->with(
                    'error',
                    'Tu usuario no tiene una sucursal asignada.'
                );
        }

        /*
         * Recuperar la sucursal activa almacenada en sesión.
         */
        $sucursalActivaId = session('sucursal_activa_id');

        /*
         * Si la sucursal activa ya no pertenece al usuario,
         * establecer automáticamente la primera sucursal disponible.
         */
        if (
            !$sucursalActivaId ||
            !$sucursales->contains('id', (int) $sucursalActivaId)
        ) {
            session([
                'sucursal_activa_id' => $sucursales->first()->id,
            ]);
        }

        return $next($request);
    }
}