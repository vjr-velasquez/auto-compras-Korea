<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Mi Tienda</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-900">
    <div class="min-h-screen md:flex">
        <aside class="border-b border-slate-200 p-5 md:w-56 md:border-b-0 md:border-r">
            <a href="{{ route('productos.index') }}" class="inline-block text-xl font-bold leading-tight">Mi<br>Tienda</a>
            <nav class="mt-8 space-y-1 text-sm" aria-label="Navegación principal">
                <p class="px-3 pb-2 text-xs font-semibold uppercase text-slate-400">Explorar</p>
                @if (auth()->user()?->is_admin)
                    <a href="{{ route('panel') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('panel') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}" @if(request()->routeIs('panel')) aria-current="page" @endif>Panel</a>
                @endif
                <a href="{{ route('productos.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('productos.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}" @if(request()->routeIs('productos.*')) aria-current="page" @endif>Productos</a>
                <a href="{{ route('carrito.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('carrito.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}" @if(request()->routeIs('carrito.*')) aria-current="page" @endif>Carrito ({{ array_sum(session('carrito', [])) }})</a>
                @auth
                    <a href="{{ route('pedidos.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('pedidos.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}" @if(request()->routeIs('pedidos.*')) aria-current="page" @endif>Mis pedidos</a>
                @endauth
                <a href="{{ route('planes') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('planes') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}" @if(request()->routeIs('planes')) aria-current="page" @endif>Planes</a>
            </nav>

            <div class="mt-8 border-t border-slate-200 pt-5 text-sm">
                @auth
                    <p class="mb-3 break-words px-3 font-semibold">{{ auth()->user()->name }}</p>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-slate-600 hover:bg-slate-100">Cerrar sesión</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('login') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('register') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">Crear cuenta</a>
                @endauth
            </div>
        </aside>

        <main class="min-w-0 flex-1">
            <header class="border-b border-slate-200 p-6 md:p-10">
                <h1 class="text-3xl font-semibold">@yield('page_title')</h1>
                <p class="mt-2 text-sm text-slate-500">@yield('page_description')</p>
            </header>
            @yield('content')
        </main>
    </div>
</body>
</html>
