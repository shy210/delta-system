<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Exports\CustomersExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerController extends Controller
{
    /**
     * Obtener la sucursal activa y comprobar
     * que el usuario tenga acceso a ella.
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
     * Comprobar que el cliente pertenece
     * a la sucursal activa.
     */
    private function ensureBelongsToActiveBranch(Customer $customer): void
    {
        $branchId = $this->activeBranchId();

        abort_unless(
            (int) $customer->branch_id === $branchId,
            404
        );
    }

    /**
     * Mostrar clientes de la sucursal activa.
     */
    public function index()
    {
        $branchId = $this->activeBranchId();

        $customers = Customer::with('user', 'branch')
            ->where('branch_id', $branchId)
            ->latest()
            ->get();

        return view('admin.clientes.index', compact('customers'));
    }

    /**
     * Formulario para crear cliente.
     */
    public function create()
    {
        $this->activeBranchId();

        return view('admin.clientes.create');
    }

    /**
     * Guardar nuevo cliente.
     */
    public function store(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',

            'pais' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20',

            'correo' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'contacto_alternativo' => 'nullable|string|max:255',

            'codigo_postal' => 'required|string|max:10',
            'estado' => 'required|string|max:100',
            'municipio' => 'required|string|max:100',
            'colonia' => 'required|string|max:150',
            'calle' => 'required|string|max:255',
            'numero_exterior' => 'required|string|max:20',
            'numero_interior' => 'nullable|string|max:20',

            'fecha_nacimiento' => 'required|date',

            'precio' => [
                'required',
                'in:Precio público,Precio mayoreo,Precio técnico',
            ],

            'tipo_identificacion' => 'required|string|max:100',
            'razon_social' => 'required|string|max:255',
            'regimen_fiscal' => 'required|string|max:150',
            'empresa' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $branchId) {

            $user = User::create([
                'name' => trim(
                    $validated['nombre'] . ' ' .
                    $validated['apellido_paterno'] . ' ' .
                    $validated['apellido_materno']
                ),

                'email' => $validated['correo'],
                'password' => 'Delta12345',
                'role' => 'client',
            ]);

            Customer::create([
                ...$validated,
                'user_id' => $user->id,
                'branch_id' => $branchId,
            ]);
        });

        return redirect()
            ->route('customers.index')
            ->with('success', 'El cliente se agregó correctamente.');
    }

    /**
     * Mostrar un cliente.
     */
    public function show(Customer $customer)
    {
        $this->ensureBelongsToActiveBranch($customer);

        $customer->load(
            'user',
            'branch'
        );

        return view(
            'admin.clientes.show',
            compact('customer')
        );
    }

    /**
     * Formulario para editar cliente.
     */
    public function edit(Customer $customer)
    {
        $this->ensureBelongsToActiveBranch($customer);

        $customer->load('user');

        return view(
            'admin.clientes.edit',
            compact('customer')
        );
    }

    /**
     * Actualizar cliente.
     */
    public function update(
        Request $request,
        Customer $customer
    ) {
        $this->ensureBelongsToActiveBranch($customer);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',

            'pais' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20',

            'correo' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($customer->user_id),
            ],

            'contacto_alternativo' => 'nullable|string|max:255',

            'codigo_postal' => 'required|string|max:10',
            'estado' => 'required|string|max:100',
            'municipio' => 'required|string|max:100',
            'colonia' => 'required|string|max:150',
            'calle' => 'required|string|max:255',
            'numero_exterior' => 'required|string|max:20',
            'numero_interior' => 'nullable|string|max:20',

            'fecha_nacimiento' => 'required|date',

            'precio' => [
                'required',
                'in:Precio público,Precio mayoreo,Precio técnico',
            ],

            'tipo_identificacion' => 'required|string|max:100',
            'razon_social' => 'required|string|max:255',
            'regimen_fiscal' => 'required|string|max:150',
            'empresa' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $customer) {

            $customer->update($validated);

            if ($customer->user) {
                $customer->user->update([
                    'name' => trim(
                        $validated['nombre'] . ' ' .
                        $validated['apellido_paterno'] . ' ' .
                        $validated['apellido_materno']
                    ),

                    'email' => $validated['correo'],
                ]);
            }
        });

        return redirect()
            ->route('customers.index')
            ->with('success', 'El cliente se actualizó correctamente.');
    }

    /**
     * Eliminar cliente.
     */
    public function destroy(Customer $customer)
    {
        $this->ensureBelongsToActiveBranch($customer);

        DB::transaction(function () use ($customer) {

            $user = $customer->user;

            $customer->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('customers.index')
            ->with('success', 'El cliente se eliminó correctamente.');
    }

    /**
     * Exportar clientes a Excel.
     */
    public function exportExcel(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim(
            (string) $request->input('search', '')
        );

        return Excel::download(
            new CustomersExport(
                $branchId,
                $search
            ),
            'clientes.xlsx'
        );
    }

    /**
     * Exportar clientes a PDF.
     */
    public function exportPdf(Request $request)
    {
        $branchId = $this->activeBranchId();

        $search = trim(
            (string) $request->input('search', '')
        );

        $query = Customer::query()
            ->where('branch_id', $branchId);

        if ($search !== '') {

            $search = mb_strtolower($search);

            $query->where(function ($q) use ($search) {

                $q->whereRaw(
                    "LOWER(
                        CONCAT_WS(
                            ' ',
                            nombre,
                            apellido_paterno,
                            apellido_materno
                        )
                    ) LIKE ?",
                    ["%{$search}%"]
                )

                ->orWhereRaw(
                    'LOWER(telefono) LIKE ?',
                    ["%{$search}%"]
                )

                ->orWhereRaw(
                    'LOWER(whatsapp) LIKE ?',
                    ["%{$search}%"]
                )

                ->orWhereRaw(
                    'LOWER(correo) LIKE ?',
                    ["%{$search}%"]
                );
            });
        }

        $customers = $query
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'admin.clientes.pdf',
            compact(
                'customers',
                'search'
            )
        );

        $pdf->setPaper(
            'a4',
            'portrait'
        );

        return $pdf->download(
            'clientes.pdf'
        );
    }
}