@extends('layouts.app')

@section('title', 'Carrito')
@section('page_title', 'Tu carrito')
@section('page_description', 'Revisa los productos que agregaste.')

@section('content')
    <section class="mx-auto max-w-4xl p-6 md:p-10">
        @if (session('mensaje'))
            <p class="mb-6 rounded-lg bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('mensaje') }}</p>
        @endif

        @if ($errors->has('carrito'))
            <p class="mb-6 rounded-lg bg-red-50 p-4 text-sm text-red-700" role="alert">{{ $errors->first('carrito') }}</p>
        @endif

        @if (empty($items))
            <div class="rounded-xl border border-slate-200 p-8 text-center">
                <p class="text-slate-600">Tu carrito está vacío.</p>
                <a href="{{ route('productos.index') }}" class="mt-4 inline-block rounded-lg bg-slate-900 px-4 py-2 text-white hover:bg-slate-700">Ver productos</a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($items as $item)
                    <article class="flex flex-wrap items-center gap-4 rounded-xl border border-slate-200 p-5">
                        <span class="flex size-16 items-center justify-center rounded-lg bg-amber-100 text-3xl" aria-hidden="true">{{ $item['producto']->icono }}</span>
                        <div class="min-w-40 flex-1">
                            <h2 class="font-semibold">{{ $item['producto']->nombre }}</h2>
                            <p class="text-sm text-slate-500">Q {{ number_format($item['producto']->precio, 2) }} × {{ $item['cantidad'] }}</p>
                        </div>
                        <p class="font-semibold">Q {{ number_format($item['subtotal'], 2) }}</p>
                        <form action="{{ route('carrito.eliminar', $item['producto']->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:underline">Eliminar</button>
                        </form>
                    </article>
                @endforeach
            </div>
            <div class="mt-6 flex items-center justify-between border-t border-slate-200 pt-6 text-xl font-bold">
                <span>Total</span>
                <span>Q {{ number_format($total, 2) }}</span>
            </div>
            <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('productos.index') }}" class="text-sm font-medium text-slate-700 underline">Seguir comprando</a>
                @auth
                    <form action="{{ route('pedidos.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2.5 font-semibold text-white hover:bg-slate-700">Confirmar pedido de prueba</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-slate-900 px-5 py-2.5 font-semibold text-white hover:bg-slate-700">Inicia sesión para confirmar</a>
                @endauth
            </div>
            <p class="mt-3 text-sm text-slate-500">Esta demostración no solicita tarjeta ni realiza cobros.</p>
        @endif
    </section>
@endsection
