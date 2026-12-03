<?php

namespace App\Http\Controllers;

use App\Exports\SupplierExport;
use App\Models\Product;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SupplierController extends Controller
{
    /**
     * Obtener la sucursal activa del usuario.
     */
    private function activeBranchId(): int
    {
        $branchId = session('sucursal_activa_id');

        if (!$branchId) {
            abort(403, 'No hay una sucursal activa seleccionada.');
        }

        return (int) $branchId;
    }

    /**
     * Verificar que el proveedor pertenezca a la sucursal activa.
     */
    private function ensureBelongsToActiveBranch(Supplier $supplier): void
    {
        if ((int) $supplier->sucursal_id !== $this->activeBranchId()) {
            abort(404);
        }
    }

    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $branchId = $this->activeBranchId();

        $suppliers = Supplier::query()
            ->where('sucursal_id', $branchId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nombre', 'like', '%' . $search . '%')
                        ->orWhere('whatsapp', 'like', '%' . $search . '%')
                        ->orWhere('telefono', 'like', '%' . $search . '%')
                        ->orWhere('correo', 'like', '%' . $search . '%')
                        ->orWhere('direccion', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $activeBranch = auth()->user()
            ->branches()
            ->where('branches.id', $branchId)
            ->first();

        return view('suppliers.index', compact(
            'suppliers',
            'search',
            'activeBranch'
        ));
    }

    public function create()
    {
        $branchId = $this->activeBranchId();

        $activeBranch = auth()->user()
            ->branches()
            ->where('branches.id', $branchId)
            ->first();

        if (!$activeBranch) {
            abort(403, 'No tienes acceso a la sucursal activa.');
        }

        return view('suppliers.create', compact('activeBranch'));
    }

    public function store(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
            ],
            'whatsapp' => [
                'nullable',
                'string',
                'max:30',
            ],
            'telefono' => [
                'nullable',
                'string',
                'max:30',
            ],
            'correo' => [
                'nullable',
                'email',
                'max:255',
            ],
            'direccion' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'nombre.required' => 'El nombre del proveedor es obligatorio.',
            'nombre.string' => 'El nombre del proveedor no es válido.',
            'nombre.max' => 'El nombre del proveedor no puede superar los 255 caracteres.',
            'whatsapp.max' => 'El WhatsApp no puede superar los 30 caracteres.',
            'telefono.max' => 'El teléfono no puede superar los 30 caracteres.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'correo.max' => 'El correo no puede superar los 255 caracteres.',
            'direccion.max' => 'La dirección no puede superar los 1000 caracteres.',
        ]);

        // La sucursal se asigna desde la sesión.
        // Nunca se toma desde el formulario.
        $validated['sucursal_id'] = $branchId;

        Supplier::create($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Proveedor creado correctamente.');
    }

    public function show(Supplier $supplier)
    {
        $this->ensureBelongsToActiveBranch($supplier);

        $supplier->load('sucursal');

        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        $this->ensureBelongsToActiveBranch($supplier);

        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $this->ensureBelongsToActiveBranch($supplier);

        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
            ],
            'whatsapp' => [
                'nullable',
                'string',
                'max:30',
            ],
            'telefono' => [
                'nullable',
                'string',
                'max:30',
            ],
            'correo' => [
                'nullable',
                'email',
                'max:255',
            ],
            'direccion' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'nombre.required' => 'El nombre del proveedor es obligatorio.',
            'nombre.string' => 'El nombre del proveedor no es válido.',
            'nombre.max' => 'El nombre del proveedor no puede superar los 255 caracteres.',
            'whatsapp.max' => 'El WhatsApp no puede superar los 30 caracteres.',
            'telefono.max' => 'El teléfono no puede superar los 30 caracteres.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'correo.max' => 'El correo no puede superar los 255 caracteres.',
            'direccion.max' => 'La dirección no puede superar los 1000 caracteres.',
        ]);

        // Nunca permitimos cambiar el proveedor de sucursal
        // mediante el formulario.
        $supplier->update($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Supplier $supplier)
    {
        $this->ensureBelongsToActiveBranch($supplier);

        // No permitir eliminar un proveedor que ya está
        // siendo utilizado por productos.
        if (Product::where('supplier_id', $supplier->id)->exists()) {
            return redirect()
                ->route('suppliers.index')
                ->with(
                    'error',
                    'No puedes eliminar este proveedor porque está asociado a uno o más productos.'
                );
        }

        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Proveedor eliminado correctamente.');
    }

    public function exportExcel(Request $request)
    {
        $search = $request->input('search', '');
        $branchId = $this->activeBranchId();

        return Excel::download(
            new SupplierExport($search, $branchId),
            'proveedores.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $search = $request->input('search', '');
        $branchId = $this->activeBranchId();

        $suppliers = Supplier::query()
            ->where('sucursal_id', $branchId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nombre', 'like', '%' . $search . '%')
                        ->orWhere('whatsapp', 'like', '%' . $search . '%')
                        ->orWhere('telefono', 'like', '%' . $search . '%')
                        ->orWhere('correo', 'like', '%' . $search . '%')
                        ->orWhere('direccion', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nombre')
            ->get();

        $activeBranch = auth()->user()
            ->branches()
            ->where('branches.id', $branchId)
            ->first();

        $pdf = Pdf::loadView(
            'suppliers.export-pdf',
            compact('suppliers', 'activeBranch')
        );

        return $pdf->download('proveedores.pdf');
    }
}