@extends('layouts.app')

@section('title', 'Editar producto')
@section('page_title', 'Editar producto')
@section('page_description', 'Actualiza la información y las fotos de este producto.')

@section('content')
    <div class="mx-auto max-w-3xl p-6 md:p-10">
        @include('productos.partials.form')
    </div>
@endsection
