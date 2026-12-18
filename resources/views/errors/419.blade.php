<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesión expirada | Mi Tienda</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 p-6 text-slate-900">
    <main class="w-full max-w-md rounded-xl border border-slate-200 bg-white p-8 text-center shadow-sm">
        <p class="text-sm font-semibold text-amber-700">Sesión expirada</p>
        <h1 class="mt-2 text-2xl font-bold">La página necesita actualizarse</h1>
        <p class="mt-3 text-sm text-slate-600">Tu sesión cambió o estuvo inactiva. Vuelve al catálogo, carga la página de nuevo y agrega el producto al carrito.</p>
        <a href="{{ route('productos.index') }}" class="mt-6 inline-block rounded-lg bg-slate-900 px-5 py-2.5 font-semibold text-white hover:bg-slate-700">Volver a productos</a>
    </main>
</body>
</html>
