@extends('layouts.app')

@section('title', 'Crear cuenta')
@section('page_title', 'Crear cuenta')
@section('page_description', 'Regístrate para acceder al panel y agregar productos.')

@section('content')
    <div class="mx-auto max-w-md p-6 md:p-10">
        <form action="{{ route('register.store') }}" method="POST" class="space-y-5 rounded-xl border border-slate-200 p-6 shadow-sm">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="255" autocomplete="name" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none">
                @error('name') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none">
                @error('email') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold">Contraseña</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none">
                @error('password') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold">Confirmar contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none">
            </div>

            <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-2.5 font-medium text-white hover:bg-slate-700">Crear cuenta</button>
            <p class="text-center text-sm text-slate-600">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="font-semibold text-slate-900 underline">Inicia sesión</a></p>
        </form>
    </div>
@endsection
