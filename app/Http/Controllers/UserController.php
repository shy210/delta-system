<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Models\Branch;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    /**
     * Perfiles disponibles en Delta System.
     */
    private function perfiles(): array
    {
        return [
            'administrador',
            'vendedor',
            'cajero',
            'recepcionista',
            'almacenista',
            'tecnico',
            'gerente',
            'tecnico_externo',
            'cobrador_vendedor',
            'cobrador',
        ];
    }

    /**
     * Consulta base de usuarios.
     */
    private function usersQuery(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perfil = trim((string) $request->input('perfil', ''));

        return User::with('branches')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('telefono', 'like', '%' . $search . '%')
                        ->orWhere('pais', 'like', '%' . $search . '%');
                });
            })
            ->when($perfil !== '', function ($query) use ($perfil) {
                $query->where('role', $perfil);
            });
    }

    /**
     * Mostrar listado de usuarios.
     */
    public function index(Request $request)
    {
        $usuarios = $this->usersQuery($request)
            ->latest('id')
            ->get();

        $search = trim((string) $request->input('search', ''));
        $perfil = trim((string) $request->input('perfil', ''));

        return view('admin.usuarios.index', [
            'usuarios' => $usuarios,
            'search' => $search,
            'perfil' => $perfil,
            'perfiles' => $this->perfiles(),
        ]);
    }

    /**
     * Mostrar formulario para crear usuario.
     */
    public function create()
    {
        $sucursales = Branch::orderBy('nombre')->get();

        return view('admin.usuarios.create', [
            'sucursales' => $sucursales,
            'perfiles' => $this->perfiles(),
        ]);
    }

    /**
     * Guardar nuevo usuario.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'pais' => [
                'required',
                'string',
                'max:100',
            ],

            'role' => [
                'required',
                Rule::in($this->perfiles()),
            ],

            'telefono' => [
                'required',
                'string',
                'max:30',
            ],

            'sucursal_id' => [
                'nullable',
                'integer',
                'exists:branches,id',
            ],
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'pais.required' => 'El país es obligatorio.',
            'role.required' => 'Selecciona un perfil.',
            'role.in' => 'El perfil seleccionado no es válido.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'sucursal_id.exists' => 'La sucursal seleccionada no existe.',
        ]);

        DB::transaction(function () use ($validated) {
            $usuario = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'pais' => $validated['pais'],
                'role' => $validated['role'],
                'telefono' => $validated['telefono'],
            ]);

            if (!empty($validated['sucursal_id'])) {
                $usuario->branches()->sync([
                    $validated['sucursal_id'],
                ]);
            }
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'El usuario se creó correctamente.');
    }

    /**
     * Mostrar información del usuario.
     */
    public function show(User $user)
    {
        $user->load('branches');

        return view('admin.usuarios.show', [
            'usuario' => $user,
        ]);
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(User $user)
    {
        $user->load('branches');

        $sucursales = Branch::orderBy('nombre')->get();

        return view('admin.usuarios.edit', [
            'usuario' => $user,
            'sucursales' => $sucursales,
            'perfiles' => $this->perfiles(),
        ]);
    }

    /**
     * Actualizar usuario.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'pais' => [
                'required',
                'string',
                'max:100',
            ],

            'role' => [
                'required',
                Rule::in($this->perfiles()),
            ],

            'telefono' => [
                'required',
                'string',
                'max:30',
            ],

            'sucursal_id' => [
                'nullable',
                'integer',
                'exists:branches,id',
            ],
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'pais.required' => 'El país es obligatorio.',
            'role.required' => 'Selecciona un perfil.',
            'role.in' => 'El perfil seleccionado no es válido.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'sucursal_id.exists' => 'La sucursal seleccionada no existe.',
        ]);

        DB::transaction(function () use ($validated, $user) {
            $datos = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'pais' => $validated['pais'],
                'role' => $validated['role'],
                'telefono' => $validated['telefono'],
            ];

            /*
             * Si dejaron la contraseña vacía,
             * conservamos la actual.
             */
            if (!empty($validated['password'])) {
                $datos['password'] = $validated['password'];
            }

            $user->update($datos);

            $user->branches()->sync(
                !empty($validated['sucursal_id'])
                    ? [$validated['sucursal_id']]
                    : []
            );
        });

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'El usuario se actualizó correctamente.');
    }

    /**
     * Eliminar usuario.
     */
    public function destroy(User $user)
    {
        if ((int) $user->id === (int) auth()->id()) {
            return redirect()
                ->route('users.index')
                ->with(
                    'error',
                    'No puedes eliminar el usuario con el que estás conectado.'
                );
        }

        DB::transaction(function () use ($user) {
            $user->branches()->detach();
            $user->delete();
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'El usuario se eliminó correctamente.');
    }

    /**
     * Exportar usuarios a Excel.
     */
    public function exportExcel(Request $request)
    {
        $usuarios = $this->usersQuery($request)
            ->latest('id')
            ->get();

        return Excel::download(
            new UsersExport($usuarios),
            'usuarios-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Exportar usuarios a PDF.
     */
    public function exportPdf(Request $request)
    {
        $usuarios = $this->usersQuery($request)
            ->latest('id')
            ->get();

        $pdf = Pdf::loadView(
            'admin.usuarios.pdf',
            compact('usuarios')
        );

        $pdf->setPaper('letter', 'landscape');

        return $pdf->download(
            'usuarios-' . now()->format('Y-m-d') . '.pdf'
        );
    }

    /**
     * Vista de impresión.
     */
    public function print(Request $request)
    {
        $usuarios = $this->usersQuery($request)
            ->latest('id')
            ->get();

        return view(
            'admin.usuarios.print',
            compact('usuarios')
        );
    }
}