@extends('layouts.app')

@section('title', 'Agregar producto')
@section('page_title', 'Agregar producto')
@section('page_description', 'Completa los datos y agrega fotos para publicarlo en el catálogo.')

@section('content')
    <div class="mx-auto max-w-3xl p-6 md:p-10">
        @include('productos.partials.form')
    </div>
@endsection
