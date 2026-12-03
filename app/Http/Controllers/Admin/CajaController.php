<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Caja;
use Illuminate\Http\Request;

class CajaController extends Controller
{
    public function index()
    {
        $sucursalId = session('sucursal_activa_id');

        $cajas = Caja::where('sucursal_id', $sucursalId)
            ->orderBy('nombre')
            ->get();

        return view('admin.cajas.index', compact('cajas'));
    }

    public function create()
    {
        return view('admin.cajas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
            ],
        ], [
            'nombre.required' => 'El nombre de la caja es obligatorio.',
            'nombre.string' => 'El nombre de la caja no es válido.',
            'nombre.max' => 'El nombre de la caja no puede superar los 100 caracteres.',
        ]);

        Caja::create([
            'sucursal_id' => session('sucursal_activa_id'),
            'nombre' => $validated['nombre'],
        ]);

        return redirect()
            ->route('cajas.index')
            ->with('success', 'Caja registrada correctamente.');
    }

    public function show(Caja $caja)
    {
        abort_unless(
            $caja->sucursal_id === (int) session('sucursal_activa_id'),
            404
        );

        return view('admin.cajas.show', compact('caja'));
    }

    public function edit(Caja $caja)
    {
        abort_unless(
            $caja->sucursal_id === (int) session('sucursal_activa_id'),
            404
        );

        return view('admin.cajas.edit', compact('caja'));
    }

    public function update(Request $request, Caja $caja)
    {
        abort_unless(
            $caja->sucursal_id === (int) session('sucursal_activa_id'),
            404
        );

        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
            ],
        ], [
            'nombre.required' => 'El nombre de la caja es obligatorio.',
            'nombre.string' => 'El nombre de la caja no es válido.',
            'nombre.max' => 'El nombre de la caja no puede superar los 100 caracteres.',
        ]);

        $caja->update([
            'nombre' => $validated['nombre'],
        ]);

        return redirect()
            ->route('cajas.index')
            ->with('success', 'Caja actualizada correctamente.');
    }

    public function destroy(Caja $caja)
    {
        abort_unless(
            $caja->sucursal_id === (int) session('sucursal_activa_id'),
            404
        );

        $caja->delete();

        return redirect()
            ->route('cajas.index')
            ->with('success', 'Caja eliminada correctamente.');
    }
}