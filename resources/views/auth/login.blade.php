@extends('layouts.app')

@section('title', 'Iniciar sesión')
@section('page_title', 'Iniciar sesión')
@section('page_description', 'Accede a tu panel para administrar productos.')

@section('content')
    <div class="mx-auto max-w-md p-6 md:p-10">
        <form action="{{ route('login.store') }}" method="POST" class="space-y-5 rounded-xl border border-slate-200 p-6 shadow-sm">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none">
                @error('email') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold">Contraseña</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none">
                @error('password') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-2.5 font-medium text-white hover:bg-slate-700">Entrar</button>
            <p class="text-center text-sm text-slate-600">¿No tienes cuenta? <a href="{{ route('register') }}" class="font-semibold text-slate-900 underline">Regístrate</a></p>
        </form>
    </div>
@endsection
