<x-app-layout>
    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <a
                    href="{{ route('users.show', $usuario) }}"
                    class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-cyan-600 dark:text-slate-400 dark:hover:text-cyan-400"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Volver al usuario
                </a>

                <h1 class="mt-4 text-2xl font-bold text-slate-900 dark:text-white">
                    Editar usuario
                </h1>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Actualiza la información, perfil o sucursal del usuario.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-900/50 dark:bg-red-950/30">
                    <ul class="list-disc space-y-1 pl-5 text-sm text-red-600 dark:text-red-400">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('users.update', $usuario) }}"
                class="space-y-6"
            >
                @csrf
                @method('PUT')

                <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-800">

                    <div class="mb-6 border-b border-slate-200 pb-5 dark:border-slate-700">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                            Información del usuario
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div class="md:col-span-2">
                            <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Nombre completo *
                            </label>

                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name', $usuario->name) }}"
                                required
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Correo *
                            </label>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email', $usuario->email) }}"
                                required
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                        </div>

                        <div>
                            <label for="telefono" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Teléfono *
                            </label>

                            <input
                                id="telefono"
                                name="telefono"
                                type="tel"
                                value="{{ old('telefono', $usuario->telefono) }}"
                                required
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                        </div>

                        <div>
                            <label for="pais" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                País *
                            </label>

                            <input
                                id="pais"
                                name="pais"
                                type="text"
                                value="{{ old('pais', $usuario->pais ?: 'México') }}"
                                required
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                        </div>

                        <div>
                            <label for="role" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Perfil *
                            </label>

                            <select
                                id="role"
                                name="role"
                                required
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                                @foreach($perfiles as $perfil)
                                    <option
                                        value="{{ $perfil }}"
                                        @selected(old('role', $usuario->role) === $perfil)
                                    >
                                        {{ match($perfil) {
                                            'administrador' => 'Administrador',
                                            'vendedor' => 'Vendedor',
                                            'cajero' => 'Cajero',
                                            'recepcionista' => 'Recepcionista',
                                            'almacenista' => 'Almacenista',
                                            'tecnico' => 'Técnico',
                                            'gerente' => 'Gerente',
                                            'tecnico_externo' => 'Técnico externo',
                                            'cobrador_vendedor' => 'Cobrador vendedor',
                                            'cobrador' => 'Cobrador',
                                            default => $perfil,
                                        } }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="sucursal_id" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Sucursal
                            </label>

                            @php
                                $sucursalActual = $usuario->branches->first()?->id;
                            @endphp

                            <select
                                id="sucursal_id"
                                name="sucursal_id"
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                                <option value="">Sin sucursal</option>

                                @foreach($sucursales as $sucursal)
                                    <option
                                        value="{{ $sucursal->id }}"
                                        @selected(old('sucursal_id', $sucursalActual) == $sucursal->id)
                                    >
                                        {{ $sucursal->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-800">

                    <div class="mb-6 border-b border-slate-200 pb-5 dark:border-slate-700">
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                            Cambiar contraseña
                        </h2>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Déjala vacía si no deseas cambiar la contraseña actual.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Nueva contraseña
                            </label>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                placeholder="Mínimo 8 caracteres"
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Confirmar nueva contraseña
                            </label>

                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                placeholder="Repite la contraseña"
                                class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500 dark:border-slate-600 dark:bg-slate-700 dark:text-white"
                            >
                        </div>

                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('users.show', $usuario) }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 px-5 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-cyan-600 px-5 text-sm font-semibold text-white hover:bg-cyan-700"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>

                        Guardar cambios
                    </button>

                </div>

            </form>
        </div>
    </div>
</x-app-layout>