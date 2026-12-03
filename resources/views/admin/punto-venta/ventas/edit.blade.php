<x-app-layout>

    <div class="py-6">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6">

                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                    Editar venta
                </h1>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Venta {{ $venta->folio }}
                </p>

            </div>

            @if($errors->any())

                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700 dark:border-rose-900 dark:bg-rose-950/30 dark:text-rose-300">

                    <ul class="list-disc space-y-1 pl-5">

                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <form
                method="POST"
                action="{{ route('ventas.update', $venta->id) }}"
                class="space-y-6"
            >

                @csrf
                @method('PUT')

                {{-- Datos --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900">

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div class="sm:col-span-2">

                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Cliente
                            </label>

                            <select
                                name="customer_id"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white"
                            >

                                <option value="">
                                    Público general
                                </option>

                                @foreach($clientes as $cliente)

                                    @php
                                        $nombreCliente = trim(
                                            $cliente->nombre . ' ' .
                                            $cliente->apellido_paterno . ' ' .
                                            $cliente->apellido_materno
                                        );
                                    @endphp

                                    <option
                                        value="{{ $cliente->id }}"
                                        @selected(
                                            old(
                                                'customer_id',
                                                $venta->customer_id
                                            ) == $cliente->id
                                        )
                                    >
                                        {{ $nombreCliente }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div>

                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Tipo de venta
                            </label>

                            <select
                                name="tipo_venta"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white"
                            >

                                <option
                                    value="contado"
                                    @selected(old('tipo_venta', $venta->tipo_venta) === 'contado')
                                >
                                    Contado
                                </option>

                                <option
                                    value="credito"
                                    @selected(old('tipo_venta', $venta->tipo_venta) === 'credito')
                                >
                                    Crédito
                                </option>

                            </select>

                        </div>

                        <div>

                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Estado
                            </label>

                            <select
                                name="estado"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white"
                            >

                                <option
                                    value="pendiente"
                                    @selected(old('estado', $venta->estado) === 'pendiente')
                                >
                                    Pendiente
                                </option>

                                <option
                                    value="completada"
                                    @selected(old('estado', $venta->estado) === 'completada')
                                >
                                    Completada
                                </option>

                                <option
                                    value="cancelada"
                                    @selected(old('estado', $venta->estado) === 'cancelada')
                                >
                                    Cancelada
                                </option>

                            </select>

                        </div>

                        <div>

                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
                                Subtotal
                            </label>

                            <input
                                type="text"
                                value="${{ number_format((float) $venta->subtotal, 2) }}"
                                readonly
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400"
                            >

                        </div>

                        <div>

                            <label
                                for="descuento"
                                class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Descuento
                            </label>

                            <input
                                id="descuento"
                                name="descuento"
                                type="number"
                                min="0"
                                step="0.01"
                                value="{{ old('descuento', $venta->descuento) }}"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white"
                            >

                        </div>

                        <div class="sm:col-span-2">

                            <div class="rounded-xl bg-slate-50 p-4 dark:bg-slate-800">

                                <div class="flex items-center justify-between">

                                    <span class="text-sm text-slate-500 dark:text-slate-400">
                                        Total actual
                                    </span>

                                    <span class="text-2xl font-bold text-slate-900 dark:text-white">
                                        ${{ number_format((float) $venta->total, 2) }}
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Botones --}}
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('ventas.show', $venta->id) }}"
                        class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="rounded-xl bg-cyan-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-cyan-700"
                    >
                        Guardar cambios
                    </button>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>