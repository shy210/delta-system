<?php

namespace App\Http\Controllers;

use App\Exports\ServicesExport;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ServiceController extends Controller
{
    /**
     * Obtener la sucursal activa y verificar que el usuario tenga acceso.
     */
    private function activeBranchId(): int
    {
        $branchId = session('sucursal_activa_id');

        if (!$branchId) {
            abort(403, 'No hay una sucursal activa seleccionada.');
        }

        $hasAccess = auth()->user()
            ->branches()
            ->where('branches.id', $branchId)
            ->exists();

        if (!$hasAccess) {
            abort(403, 'No tienes acceso a la sucursal activa.');
        }

        return (int) $branchId;
    }

    /**
     * Verificar que el servicio pertenezca a la sucursal activa.
     */
    private function ensureBelongsToActiveBranch(
        Service $service,
        int $branchId
    ): void {
        if ((int) $service->branch_id !== $branchId) {
            abort(403, 'No tienes acceso a este servicio.');
        }
    }

    /**
     * Mostrar todos los servicios de la sucursal activa.
     */
    public function index(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim($request->input('search', ''));

        $services = $this->getFilteredServices(
            $search,
            $branchId
        )
            ->paginate(15)
            ->withQueryString();

        $activeServicesCount = Service::query()
            ->where('branch_id', $branchId)
            ->where('activo', true)
            ->count();

        return view('services.index', [
            'services' => $services,
            'search' => $search,
            'activeServicesCount' => $activeServicesCount,
        ]);
    }

    /**
     * Mostrar formulario para crear un servicio.
     */
    public function create()
    {
        $this->activeBranchId();

        return view('services.create');
    }

    /**
     * Guardar un nuevo servicio.
     */
    public function store(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
            ],

            'descripcion' => [
                'required',
                'string',
            ],

            'tipo' => [
                'nullable',
                'string',
                'max:100',
            ],

            'marca' => [
                'nullable',
                'string',
                'max:100',
            ],

            'modelo' => [
                'nullable',
                'string',
                'max:100',
            ],

            'precio' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | La sucursal se asigna automáticamente
        |--------------------------------------------------------------------------
        */

        $validated['branch_id'] = $branchId;

        /*
        |--------------------------------------------------------------------------
        | Código automático por sucursal
        |--------------------------------------------------------------------------
        */

        $validated['codigo'] = $this->generateCode($branchId);

        $validated['activo'] = true;

        Service::create($validated);

        return redirect()
            ->route('services.index')
            ->with(
                'success',
                'Servicio creado correctamente.'
            );
    }

    /**
     * Mostrar formulario para editar un servicio.
     */
    public function edit(Service $service)
    {
        $branchId = $this->activeBranchId();

        $this->ensureBelongsToActiveBranch(
            $service,
            $branchId
        );

        return view('services.edit', [
            'service' => $service,
        ]);
    }

    /**
     * Actualizar un servicio.
     */
    public function update(
        Request $request,
        Service $service
    ) {
        $branchId = $this->activeBranchId();

        $this->ensureBelongsToActiveBranch(
            $service,
            $branchId
        );

        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
            ],

            'descripcion' => [
                'required',
                'string',
            ],

            'tipo' => [
                'nullable',
                'string',
                'max:100',
            ],

            'marca' => [
                'nullable',
                'string',
                'max:100',
            ],

            'modelo' => [
                'nullable',
                'string',
                'max:100',
            ],

            'precio' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'activo' => [
                'nullable',
                'boolean',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | El branch_id NO se modifica desde el formulario
        |--------------------------------------------------------------------------
        */

        $validated['activo'] = $request->boolean('activo');

        $service->update($validated);

        return redirect()
            ->route('services.index')
            ->with(
                'success',
                'Servicio actualizado correctamente.'
            );
    }

    /**
     * Eliminar un servicio.
     */
    public function destroy(Service $service)
    {
        $branchId = $this->activeBranchId();

        $this->ensureBelongsToActiveBranch(
            $service,
            $branchId
        );

        /*
        |--------------------------------------------------------------------------
        | No permitir eliminar servicios utilizados en cotizaciones
        |--------------------------------------------------------------------------
        */

        if ($service->quotationItems()->exists()) {
            return redirect()
                ->route('services.index')
                ->with(
                    'error',
                    'No se puede eliminar este servicio porque ya está relacionado con una cotización.'
                );
        }

        $service->delete();

        return redirect()
            ->route('services.index')
            ->with(
                'success',
                'Servicio eliminado correctamente.'
            );
    }

    /**
     * Cambiar el estado activo/inactivo del servicio.
     */
    public function toggleStatus(Service $service)
    {
        $branchId = $this->activeBranchId();

        $this->ensureBelongsToActiveBranch(
            $service,
            $branchId
        );

        $service->update([
            'activo' => !$service->activo,
        ]);

        $mensaje = $service->activo
            ? 'Servicio activado correctamente.'
            : 'Servicio desactivado correctamente.';

        return redirect()
            ->route('services.index')
            ->with(
                'success',
                $mensaje
            );
    }

    /**
     * Exportar servicios a PDF.
     */
    public function exportPdf(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim($request->input('search', ''));

        $services = $this->getFilteredServices(
            $search,
            $branchId
        )->get();

        $pdf = Pdf::loadView('services.pdf', [
            'services' => $services,
            'search' => $search,
        ]);

        $pdf->setPaper(
            'letter',
            'landscape'
        );

        return $pdf->download(
            'servicios.pdf'
        );
    }

    /**
     * Exportar servicios a Excel.
     */
    public function exportExcel(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim($request->input('search', ''));

        return Excel::download(
            new ServicesExport(
                $branchId,
                $search
            ),
            'servicios.xlsx'
        );
    }

    /**
     * Vista de impresión.
     */
    public function print(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim($request->input('search', ''));

        $services = $this->getFilteredServices(
            $search,
            $branchId
        )->get();

        return view('services.print', [
            'services' => $services,
            'search' => $search,
        ]);
    }

    /**
     * Buscar servicios para utilizar en otros módulos.
     */
    public function search(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim($request->input('search', ''));

        $services = $this->getFilteredServices(
            $search,
            $branchId
        )
            ->where('activo', true)
            ->limit(20)
            ->get([
                'id',
                'codigo',
                'nombre',
                'descripcion',
                'tipo',
                'marca',
                'modelo',
                'precio',
            ]);

        return response()->json($services);
    }

    /**
     * Obtener servicios filtrados de la sucursal activa.
     */
    private function getFilteredServices(
        string $search,
        int $branchId
    ) {
        return Service::query()
            ->where('branch_id', $branchId)
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where(
                            'nombre',
                            'like',
                            "%{$search}%"
                        )
                            ->orWhere(
                                'descripcion',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'tipo',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'marca',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'modelo',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'codigo',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'categoria',
                                'like',
                                "%{$search}%"
                            );
                    });
                }
            )
            ->orderBy('nombre');
    }

    /**
     * Generar código automático por sucursal.
     *
     * Ejemplo:
     *
     * Sucursal Shyrel:
     * SRV-0001
     * SRV-0002
     *
     * Sucursal Puebla:
     * SRV-0001
     * SRV-0002
     */
    private function generateCode(int $branchId): string
    {
        $lastService = Service::query()
            ->where('branch_id', $branchId)
            ->where(
                'codigo',
                'like',
                'SRV-%'
            )
            ->orderByDesc('id')
            ->first();

        if (!$lastService) {
            return 'SRV-0001';
        }

        $lastNumber = (int) str_replace(
            'SRV-',
            '',
            $lastService->codigo
        );

        return 'SRV-' . str_pad(
            $lastNumber + 1,
            4,
            '0',
            STR_PAD_LEFT
        );
    }
}