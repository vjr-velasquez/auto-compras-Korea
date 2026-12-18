@extends('layouts.app')

@section('title', 'Mis pedidos')
@section('page_title', 'Mis pedidos')
@section('page_description', 'Historial de pedidos de prueba de tu cuenta.')

@section('content')
    <div class="mx-auto max-w-4xl space-y-5 p-6 md:p-10">
        @if (session('mensaje'))
            <p class="rounded-lg bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('mensaje') }}</p>
        @endif

        @if ($pedidos->isEmpty())
            <div class="rounded-xl border border-slate-200 p-8 text-center">
                <p class="text-slate-600">Todavía no has confirmado pedidos.</p>
                <a href="{{ route('productos.index') }}" class="mt-4 inline-block rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Ver productos</a>
            </div>
        @else
            @foreach ($pedidos as $pedido)
                <article class="rounded-xl border border-slate-200 p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4">
                        <div>
                            <h2 class="font-semibold">Pedido #{{ $pedido->id }}</h2>
                            <p class="text-sm text-slate-500">{{ $pedido->created_at->format('d/m/Y H:i') }} · Compra de prueba</p>
                        </div>
                        <strong>Q {{ number_format($pedido->total_centavos / 100, 2) }}</strong>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($pedido->ventas as $venta)
                            <li class="flex justify-between gap-4 py-3 text-sm">
                                <span>{{ $venta->nombre_producto ?? $venta->producto?->nombre ?? 'Producto' }} × {{ $venta->cantidad }}</span>
                                <span>Q {{ number_format($venta->precio_unitario * $venta->cantidad, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
            {{ $pedidos->links() }}
        @endif
    </div>
@endsection
