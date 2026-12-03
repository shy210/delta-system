<?php

namespace App\Http\Controllers;

use App\Exports\LocationsExport;
use App\Models\Location;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LocationController extends Controller
{
    /**
     * Obtener la sucursal activa y verificar que el usuario tenga acceso.
     */
    private function activeBranchId(): int
    {
        $branchId = session('sucursal_activa_id');

        if (!$branchId) {
            abort(
                403,
                'No hay una sucursal activa seleccionada.'
            );
        }

        $hasAccess = auth()->user()
            ->branches()
            ->where('branches.id', $branchId)
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'No tienes acceso a la sucursal activa.'
        );

        return (int) $branchId;
    }

    /**
     * Verificar que la locación pertenezca a la sucursal activa.
     */
    private function ensureBelongsToActiveBranch(
        Location $location
    ): void {
        $branchId = $this->activeBranchId();

        abort_unless(
            (int) $location->branch_id === $branchId,
            404
        );
    }

    /**
     * Lista de locaciones.
     */
    public function index(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim(
            (string) $request->input('search', '')
        );

        $locations = Location::with('user')
            ->where('branch_id', $branchId)
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $query->where(
                        'nombre',
                        'like',
                        '%' . $search . '%'
                    );
                }
            )
            ->latest()
            ->get();

        return view(
            'admin.locaciones.index',
            compact(
                'locations',
                'search'
            )
        );
    }

    /**
     * Formulario para crear una locación.
     */
    public function create()
    {
        $this->activeBranchId();

        return view(
            'admin.locaciones.create'
        );
    }

    /**
     * Guardar una nueva locación.
     */
    public function store(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate(
            [
                'nombre' => [
                    'required',
                    'string',
                    'max:255',
                ],
            ],
            [
                'nombre.required' =>
                    'El nombre de la locación es obligatorio.',

                'nombre.string' =>
                    'El nombre de la locación no es válido.',

                'nombre.max' =>
                    'El nombre no puede superar los 255 caracteres.',
            ]
        );

        Location::create([
            'branch_id' => $branchId,
            'nombre' => trim(
                $validated['nombre']
            ),
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('locations.index')
            ->with(
                'success',
                'La locación se agregó correctamente.'
            );
    }

    /**
     * Mostrar una locación.
     */
    public function show(Location $location)
    {
        $this->ensureBelongsToActiveBranch(
            $location
        );

        $location->load(
            'user',
            'branch'
        );

        return view(
            'admin.locaciones.show',
            compact('location')
        );
    }

    /**
     * Formulario para editar una locación.
     */
    public function edit(Location $location)
    {
        $this->ensureBelongsToActiveBranch(
            $location
        );

        return view(
            'admin.locaciones.edit',
            compact('location')
        );
    }

    /**
     * Actualizar una locación.
     */
    public function update(
        Request $request,
        Location $location
    ) {
        $this->ensureBelongsToActiveBranch(
            $location
        );

        $validated = $request->validate(
            [
                'nombre' => [
                    'required',
                    'string',
                    'max:255',
                ],
            ],
            [
                'nombre.required' =>
                    'El nombre de la locación es obligatorio.',

                'nombre.string' =>
                    'El nombre de la locación no es válido.',

                'nombre.max' =>
                    'El nombre no puede superar los 255 caracteres.',
            ]
        );

        $location->update([
            'nombre' => trim(
                $validated['nombre']
            ),
        ]);

        return redirect()
            ->route('locations.index')
            ->with(
                'success',
                'La locación se actualizó correctamente.'
            );
    }

    /**
     * Eliminar una locación.
     */
    public function destroy(Location $location)
    {
        $this->ensureBelongsToActiveBranch(
            $location
        );

        $location->delete();

        return redirect()
            ->route('locations.index')
            ->with(
                'success',
                'La locación se eliminó correctamente.'
            );
    }

    /**
     * Exportar locaciones a Excel.
     */
    public function exportExcel(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim(
            (string) $request->input('search', '')
        );

        return Excel::download(
            new LocationsExport(
                $branchId,
                $search
            ),
            'locaciones.xlsx'
        );
    }

    /**
     * Exportar locaciones a PDF.
     */
    public function exportPdf(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim(
            (string) $request->input('search', '')
        );

        $locations = Location::with(
                'user',
                'branch'
            )
            ->where(
                'branch_id',
                $branchId
            )
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $query->where(
                        'nombre',
                        'like',
                        '%' . $search . '%'
                    );
                }
            )
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'admin.locaciones.pdf',
            compact(
                'locations',
                'search'
            )
        );

        return $pdf->download(
            'locaciones.pdf'
        );
    }

    /**
     * Vista de impresión.
     */
    public function print(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim(
            (string) $request->input('search', '')
        );

        $locations = Location::with(
                'user',
                'branch'
            )
            ->where(
                'branch_id',
                $branchId
            )
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $query->where(
                        'nombre',
                        'like',
                        '%' . $search . '%'
                    );
                }
            )
            ->latest()
            ->get();

        return view(
            'admin.locaciones.print',
            compact(
                'locations',
                'search'
            )
        );
    }
}
