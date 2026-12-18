@extends('layouts.app')

@section('title', 'Productos')
@section('page_title', 'Productos')
@section('page_description', 'Encuentra productos por marca, modelo o serie.')

@section('content')
    <div class="space-y-5 p-5 md:p-8">
        <form action="{{ route('productos.index') }}" method="GET" class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)_auto] md:items-end" aria-label="Filtros del catálogo">
            <div>
                <label for="buscar" class="block text-xs font-semibold text-slate-600">Buscar</label>
                <input id="buscar" name="buscar" type="search" value="{{ $buscar }}" placeholder="Nombre, marca, modelo o serie" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-slate-900 focus:outline-none">
            </div>
            <div>
                <label for="categoria" class="block text-xs font-semibold text-slate-600">Categoría</label>
                <select id="categoria" name="categoria" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="">Todas</option>
                    @foreach ($categorias as $opcion)
                        <option value="{{ $opcion }}" @selected($categoria === $opcion)>{{ $opcion }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="marca" class="block text-xs font-semibold text-slate-600">Marca</label>
                <select id="marca" name="marca" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="">Todas</option>
                    @foreach ($marcas as $opcion)
                        <option value="{{ $opcion }}" @selected($marca === $opcion)>{{ $opcion }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filtrar</button>
                <a href="{{ route('productos.index') }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm hover:bg-slate-100">Limpiar</a>
            </div>
        </form>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-slate-500">{{ $productos->total() }} {{ $productos->total() === 1 ? 'producto' : 'productos' }}</p>
            @if (auth()->user()?->is_admin)
                <a href="{{ route('productos.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Agregar producto</a>
            @endif
        </div>

        @if (session('mensaje'))
            <p class="rounded-lg bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('mensaje') }}</p>
        @endif
        @if ($errors->has('carrito'))
            <p class="rounded-lg bg-red-50 p-4 text-sm text-red-700" role="alert">{{ $errors->first('carrito') }}</p>
        @endif

        @if ($productos->count() === 0)
            <div class="rounded-xl border border-slate-200 p-8 text-center">
                <h2 class="text-lg font-semibold">No encontramos productos</h2>
                <p class="mt-2 text-sm text-slate-500">Prueba otra búsqueda o limpia los filtros.</p>
            </div>
        @else
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" aria-label="Catálogo de productos">
                @foreach ($productos as $producto)
                    <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="relative aspect-[4/3] overflow-hidden bg-slate-100" data-product-carousel>
                            @if ($producto->fotos->isEmpty())
                                <div class="flex h-full items-center justify-center bg-gradient-to-br from-amber-100 to-rose-200 text-6xl" aria-hidden="true">{{ $producto->icono }}</div>
                            @else
                                @foreach ($producto->fotos as $foto)
                                    <img src="{{ Storage::disk('public')->url($foto->ruta) }}" alt="Foto {{ $loop->iteration }} de {{ $producto->nombre }}" class="h-full w-full object-cover" data-carousel-slide @if (!$loop->first) hidden @endif loading="lazy">
                                @endforeach
                                @if ($producto->fotos->count() > 1)
                                    <button type="button" data-carousel-prev aria-label="Foto anterior de {{ $producto->nombre }}" class="absolute left-2 top-1/2 -translate-y-1/2 rounded-full bg-white/90 px-2.5 py-1.5 text-sm font-bold shadow hover:bg-white">‹</button>
                                    <button type="button" data-carousel-next aria-label="Foto siguiente de {{ $producto->nombre }}" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full bg-white/90 px-2.5 py-1.5 text-sm font-bold shadow hover:bg-white">›</button>
                                    <span data-carousel-counter aria-live="polite" class="absolute bottom-2 right-2 rounded-full bg-slate-900/75 px-2 py-0.5 text-xs text-white">1 / {{ $producto->fotos->count() }}</span>
                                @endif
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $producto->marca ?: $producto->categoria }}</p>
                            <h2 class="mt-1 line-clamp-2 min-h-10 text-sm font-semibold leading-5">{{ $producto->nombre }}</h2>
                            @if ($producto->modelo || $producto->serie)
                                <p class="mt-1 truncate text-xs text-slate-500">{{ $producto->modelo ?: 'Modelo sin definir' }}@if($producto->serie) · Serie {{ $producto->serie }}@endif</p>
                            @endif
                            <div class="mt-3 flex items-center justify-between gap-2">
                                <span class="text-lg font-bold">Q {{ number_format($producto->precio, 2) }}</span>
                                <span class="text-xs {{ $producto->stock > 0 ? 'text-green-700' : 'text-red-600' }}">{{ $producto->stock > 0 ? $producto->stock.' disponibles' : 'Agotado' }}</span>
                            </div>
                            <form action="{{ route('carrito.agregar', $producto->id) }}" method="POST" class="mt-3">
                                @csrf
                                <button type="submit" @disabled($producto->stock === 0) class="w-full rounded-lg bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-700 disabled:cursor-not-allowed disabled:bg-slate-300">Agregar al carrito</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </section>
            <div>{{ $productos->links() }}</div>
        @endif
    </div>
@endsection
