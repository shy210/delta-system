<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActiveBranchController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'sucursal_id' => ['required', 'integer'],
        ]);

        $user = $request->user();

        $branch = $user->branches()
            ->where('branches.id', $request->integer('sucursal_id'))
            ->first();

        if (!$branch) {
            return back()->with(
                'error',
                'No tienes acceso a esa sucursal.'
            );
        }

        session([
            'sucursal_activa_id' => $branch->id,
        ]);

        return back()->with(
            'success',
            'Sucursal activa: ' . $branch->nombre . '.'
        );
    }
}