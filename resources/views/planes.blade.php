@extends('layouts.app')

@section('title', 'Planes')
@section('page_title', 'Planes de ejemplo')
@section('page_description', 'Una propuesta visual para mostrar opciones de suscripción.')

@section('content')
    <section class="mx-auto max-w-5xl p-6 md:p-10">
        <p class="mb-6 rounded-lg bg-amber-50 p-4 text-sm text-amber-900" role="note">Estos planes son una demostración. Todavía no hay cobros ni suscripciones activas.</p>

        <div class="grid gap-6 md:grid-cols-2">
            <article class="rounded-xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-semibold text-slate-500">Para explorar</p>
                <h2 class="mt-2 text-2xl font-bold">Gratis</h2>
                <p class="mt-2 text-3xl font-bold">Q 0 <span class="text-sm font-normal text-slate-500">/ mes</span></p>
                <ul class="mt-6 space-y-3 text-sm text-slate-700">
                    <li>✓ Explorar el catálogo</li>
                    <li>✓ Probar el carrito</li>
                </ul>
                <a href="{{ route('productos.index') }}" class="mt-8 block rounded-lg border border-slate-300 px-4 py-2.5 text-center font-medium hover:bg-slate-50">Ver productos</a>
            </article>

            <article class="rounded-xl border-2 border-slate-900 p-6 shadow-sm">
                <p class="text-sm font-semibold text-slate-500">Propuesta futura</p>
                <h2 class="mt-2 text-2xl font-bold">Pro</h2>
                <p class="mt-2 text-3xl font-bold">Precio por definir</p>
                <ul class="mt-6 space-y-3 text-sm text-slate-700">
                    <li>✓ Funciones premium por definir</li>
                    <li>✓ Gestión de suscripción por definir</li>
                </ul>
                <p class="mt-8 rounded-lg bg-slate-100 px-4 py-2.5 text-center font-medium text-slate-600">Próximamente</p>
            </article>
        </div>
    </section>
@endsection
