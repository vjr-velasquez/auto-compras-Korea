@extends('layouts.app')

@section('title', 'Administración')
@section('page_title', 'Panel de administración')
@section('page_description', 'Ventas de prueba, existencias y alertas de inventario.')

@section('content')
    <div class="mx-auto max-w-7xl space-y-8 p-6 md:p-10">
        @if (session('mensaje'))
            <p class="rounded-lg bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('mensaje') }}</p>
        @endif

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Resumen de inventario">
            <div class="rounded-xl border border-slate-200 p-5">
                <p class="text-sm text-slate-500">Productos</p>
                <p class="mt-2 text-3xl font-bold">{{ $productos->count() }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 p-5">
                <p class="text-sm text-slate-500">Unidades en bodega</p>
                <p class="mt-2 text-3xl font-bold">{{ $productos->sum('stock') }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 p-5">
                <p class="text-sm text-slate-500">Unidades vendidas</p>
                <p class="mt-2 text-3xl font-bold">{{ $unidadesVendidas }}</p>
            </div>
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                <p class="text-sm text-amber-800">Alertas: menos de 5</p>
                <p class="mt-2 text-3xl font-bold text-amber-950">{{ $alertas->count() }}</p>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 p-6">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-semibold">Alertas de inventario</h2>
                    <p class="mt-1 text-sm text-slate-500">Productos con menos de 5 unidades disponibles.</p>
                </div>
                <a href="#inventario" class="text-sm font-semibold underline">Administrar existencias</a>
            </div>
            @if ($alertas->isEmpty())
                <p class="rounded-lg bg-green-50 p-4 text-sm text-green-800">No hay productos por debajo del mínimo.</p>
            @else
                <ul class="divide-y divide-slate-200">
                    @foreach ($alertas as $producto)
                        <li class="flex items-center justify-between gap-4 py-3">
                            <span class="font-medium">{{ $producto->nombre }}</span>
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-sm font-semibold text-amber-900">{{ $producto->stock }} unidades</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <div class="grid gap-8 xl:grid-cols-2">
            <section class="rounded-xl border border-slate-200 p-6">
                <h2 class="text-xl font-semibold">Productos más vendidos</h2>
                <p class="mt-1 text-sm text-slate-500">Según las ventas de prueba registradas por administración.</p>
                @if ($masVendidos->isEmpty())
                    <p class="mt-5 rounded-lg bg-slate-50 p-4 text-sm text-slate-600">Aún no hay ventas registradas.</p>
                @else
                    <ol class="mt-5 divide-y divide-slate-200">
                        @foreach ($masVendidos as $producto)
                            <li class="flex justify-between gap-4 py-3">
                                <span>{{ $loop->iteration }}. {{ $producto->nombre }}</span>
                                <strong>{{ $producto->unidades_vendidas }} unidades @if($producto->trashed()) <span class="text-xs font-normal text-slate-500">(archivado)</span> @endif</strong>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>

            <section class="rounded-xl border border-slate-200 p-6">
                <h2 class="text-xl font-semibold">Registrar venta de prueba</h2>
                <p class="mt-1 text-sm text-slate-500">Esta acción descuenta existencias. No procesa pagos.</p>
                <form action="{{ route('admin.ventas.store') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="producto_id" class="block text-sm font-semibold">Producto</label>
                        <select id="producto_id" name="producto_id" required class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="">Selecciona un producto</option>
                            @foreach ($productos->where('stock', '>', 0) as $producto)
                                <option value="{{ $producto->id }}" @selected(old('producto_id') == $producto->id)>{{ $producto->nombre }} ({{ $producto->stock }} disponibles)</option>
                            @endforeach
                        </select>
                        @error('producto_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="cantidad" class="block text-sm font-semibold">Cantidad vendida</label>
                        <input id="cantidad" name="cantidad" type="number" value="{{ old('cantidad', 1) }}" min="1" step="1" required class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2">
                        @error('cantidad') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 font-medium text-white hover:bg-slate-700">Registrar venta</button>
                </form>
            </section>
        </div>

        <section id="inventario" class="rounded-xl border border-slate-200 p-6">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-semibold">Existencias por producto</h2>
                    <p class="mt-1 text-sm text-slate-500">Ajusta el valor cuando recibas o cuentes unidades en bodega.</p>
                </div>
                <a href="{{ route('productos.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Agregar producto</a>
            </div>
            @if ($productos->isEmpty())
                <p class="text-sm text-slate-600">Todavía no hay productos.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-lg text-left text-sm">
                        <thead class="border-b border-slate-200 text-slate-500">
                            <tr><th scope="col" class="pb-3">Producto</th><th scope="col" class="pb-3">Categoría</th><th scope="col" class="pb-3">En bodega</th><th scope="col" class="pb-3">Actualizar</th><th scope="col" class="pb-3">Acciones</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($productos as $producto)
                                <tr>
                                    <td class="py-3 pr-4 font-medium">{{ $producto->nombre }}</td>
                                    <td class="py-3 pr-4">{{ $producto->categoria }}</td>
                                    <td class="py-3 pr-4">{{ $producto->stock }}</td>
                                    <td class="py-3">
                                        <form action="{{ route('admin.stock.update', $producto) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label for="stock-{{ $producto->id }}" class="sr-only">Existencias de {{ $producto->nombre }}</label>
                                            <input id="stock-{{ $producto->id }}" name="stock" type="number" value="{{ $producto->stock }}" min="0" step="1" required class="w-24 rounded-lg border border-slate-300 px-2 py-1.5">
                                            <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 font-medium hover:bg-slate-50">Guardar</button>
                                        </form>
                                    </td>
                                    <td class="py-3">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('productos.edit', $producto) }}" class="font-medium text-slate-800 underline">Editar</a>
                                            <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto del catálogo?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-red-600 underline">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
