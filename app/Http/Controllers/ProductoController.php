<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ProductoController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'categoria' => ['nullable', 'string', 'max:255'],
            'marca' => ['nullable', 'string', 'max:255'],
        ]);

        $buscar = trim($filtros['buscar'] ?? '');
        $categoria = $filtros['categoria'] ?? '';
        $marca = $filtros['marca'] ?? '';

        $productos = Producto::query()
            ->with('fotos')
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($query) use ($buscar) {
                    $texto = '%'.$buscar.'%';
                    $query->where('nombre', 'like', $texto)
                        ->orWhere('marca', 'like', $texto)
                        ->orWhere('modelo', 'like', $texto)
                        ->orWhere('serie', 'like', $texto);
                });
            })
            ->when($categoria !== '', fn ($query) => $query->where('categoria', $categoria))
            ->when($marca !== '', fn ($query) => $query->where('marca', $marca))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $categorias = Producto::query()->distinct()->orderBy('categoria')->pluck('categoria');
        $marcas = Producto::query()->whereNotNull('marca')->where('marca', '!=', '')
            ->distinct()->orderBy('marca')->pluck('marca');

        return view('productos', compact('productos', 'categorias', 'marcas', 'buscar', 'categoria', 'marca'));
    }

    public function create(): View
    {
        return view('productos-crear', ['producto' => new Producto()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        $rutasGuardadas = [];

        try {
            DB::transaction(function () use ($datos, $request, &$rutasGuardadas): void {
                $producto = Producto::create(Arr::only($datos, $this->camposProducto()));
                $this->guardarFotos($producto, $request->file('fotos', []), 0, $rutasGuardadas);
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($rutasGuardadas);
            throw $e;
        }

        return redirect()->route('productos.index')->with('mensaje', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto): View
    {
        return view('productos-editar', ['producto' => $producto->load('fotos')]);
    }

    public function update(Request $request, Producto $producto): RedirectResponse
    {
        $datos = $this->validar($request, $producto);
        $fotosNuevas = $request->file('fotos', []);
        $idsEliminar = array_unique($datos['eliminar_fotos'] ?? []);
        $fotosEliminar = $producto->fotos()->whereIn('id', $idsEliminar)->get();

        if ($producto->fotos()->count() - $fotosEliminar->count() + count($fotosNuevas) > 6) {
            throw ValidationException::withMessages([
                'fotos' => 'Un producto puede tener como máximo 6 fotos.',
            ]);
        }

        $rutasGuardadas = [];

        try {
            DB::transaction(function () use ($producto, $datos, $fotosNuevas, $fotosEliminar, &$rutasGuardadas): void {
                $producto->update(Arr::only($datos, $this->camposProducto()));
                $siguienteOrden = ((int) $producto->fotos()->max('orden')) + 1;
                foreach ($fotosEliminar as $foto) {
                    $foto->delete();
                }
                $this->guardarFotos($producto, $fotosNuevas, $siguienteOrden, $rutasGuardadas);
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($rutasGuardadas);
            throw $e;
        }

        Storage::disk('public')->delete($fotosEliminar->pluck('ruta')->all());

        return redirect()->route('panel')->with('mensaje', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        $producto->delete();

        return redirect()->route('panel')->with('mensaje', 'Producto eliminado del catálogo. Su historial de ventas se conserva.');
    }

    private function validar(Request $request, ?Producto $producto = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'categoria' => ['required', 'string', 'max:255'],
            'marca' => ['nullable', 'string', 'max:255'],
            'modelo' => ['nullable', 'string', 'max:255'],
            'serie' => ['nullable', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'fotos' => ['nullable', 'array', 'max:6'],
            'fotos.*' => ['image', 'mimes:jpeg,png,webp', 'max:5120'],
            'eliminar_fotos' => ['sometimes', 'array'],
            'eliminar_fotos.*' => ['integer', Rule::exists('producto_fotos', 'id')
                ->where('producto_id', $producto?->id ?? 0)],
        ], [
            'required' => 'Este campo es obligatorio.',
            'numeric' => 'Ingresa un precio válido.',
            'decimal' => 'El precio puede tener hasta dos decimales.',
            'min' => 'El valor debe ser mayor que cero.',
            'max' => 'El valor ingresado es demasiado alto.',
            'fotos.max' => 'Puedes subir como máximo 6 fotos.',
            'fotos.*.image' => 'Cada archivo debe ser una imagen.',
            'fotos.*.mimes' => 'Usa imágenes JPG, PNG o WebP.',
            'fotos.*.max' => 'Cada foto debe pesar como máximo 5 MB.',
        ]);
    }

    private function camposProducto(): array
    {
        return ['nombre', 'categoria', 'marca', 'modelo', 'serie', 'precio', 'stock'];
    }

    private function guardarFotos(Producto $producto, array $fotos, int $ordenInicial, array &$rutasGuardadas): void
    {
        foreach ($fotos as $indice => $foto) {
            $ruta = $foto->store('productos/'.$producto->id, 'public');
            if ($ruta === false) {
                throw new RuntimeException('No se pudo guardar la foto del producto.');
            }
            $rutasGuardadas[] = $ruta;
            $producto->fotos()->create(['ruta' => $ruta, 'orden' => $ordenInicial + $indice]);
        }
    }
}
