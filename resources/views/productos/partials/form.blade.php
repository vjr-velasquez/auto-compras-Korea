<form action="{{ $producto->exists ? route('productos.update', $producto) : route('productos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 rounded-xl border border-slate-200 p-6 shadow-sm">
    @csrf
    @if ($producto->exists)
        @method('PUT')
    @endif

    <div>
        <label for="nombre" class="block text-sm font-semibold">Nombre *</label>
        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $producto->nombre) }}" required maxlength="255" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none" placeholder="Ej. Monitor 24 pulgadas">
        @error('nombre') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="categoria" class="block text-sm font-semibold">Categoría *</label>
            <input id="categoria" name="categoria" type="text" value="{{ old('categoria', $producto->categoria) }}" required maxlength="255" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none" placeholder="Ej. Accesorios">
            @error('categoria') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="marca" class="block text-sm font-semibold">Marca</label>
            <input id="marca" name="marca" type="text" value="{{ old('marca', $producto->marca) }}" maxlength="255" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none" placeholder="Ej. Logitech">
            @error('marca') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="modelo" class="block text-sm font-semibold">Modelo</label>
            <input id="modelo" name="modelo" type="text" value="{{ old('modelo', $producto->modelo) }}" maxlength="255" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none" placeholder="Ej. MX Master 3S">
            @error('modelo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="serie" class="block text-sm font-semibold">Serie</label>
            <input id="serie" name="serie" type="text" value="{{ old('serie', $producto->serie) }}" maxlength="255" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none" placeholder="Ej. MX-2026">
            @error('serie') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="precio" class="block text-sm font-semibold">Precio en quetzales *</label>
            <input id="precio" name="precio" type="number" value="{{ old('precio', $producto->precio) }}" required min="0.01" max="99999999.99" step="0.01" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none" placeholder="0.00">
            @error('precio') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="stock" class="block text-sm font-semibold">Unidades en bodega *</label>
            <input id="stock" name="stock" type="number" value="{{ old('stock', $producto->stock ?? 0) }}" required min="0" step="1" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-slate-900 focus:outline-none">
            @error('stock') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="fotos" class="block text-sm font-semibold">Fotos del producto</label>
        <input id="fotos" name="fotos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="mt-2 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <p class="mt-1 text-xs text-slate-500">JPG, PNG o WebP. Máximo 6 fotos por producto y 5 MB por foto.</p>
        @error('fotos') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        @if ($errors->first('fotos.*')) <p class="mt-1 text-sm text-red-600">{{ $errors->first('fotos.*') }}</p> @endif
    </div>

    @if ($producto->exists && $producto->fotos->isNotEmpty())
        <fieldset>
            <legend class="text-sm font-semibold">Fotos actuales</legend>
            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ($producto->fotos as $foto)
                    <label class="overflow-hidden rounded-lg border border-slate-200">
                        <img src="{{ Storage::disk('public')->url($foto->ruta) }}" alt="Foto {{ $loop->iteration }} de {{ $producto->nombre }}" class="aspect-square w-full object-cover">
                        <span class="flex items-center gap-2 p-2 text-xs"><input type="checkbox" name="eliminar_fotos[]" value="{{ $foto->id }}"> Quitar esta foto</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2.5 font-medium text-white hover:bg-slate-700">{{ $producto->exists ? 'Guardar cambios' : 'Crear producto' }}</button>
        <a href="{{ $producto->exists ? route('panel') : route('productos.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 font-medium hover:bg-slate-50">Cancelar</a>
    </div>
</form>
