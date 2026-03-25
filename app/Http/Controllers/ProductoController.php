<?php

namespace App\Http\Controllers;

use App\Models\Producto;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ProductoRequest;
use App\Http\Resources\ProductoResource;

class ProductoController extends Controller
{
    // Almacenamiento
    // Para pruebas locales guarda en storage/app/public
    // Requiere: php artisan storage:link
    
    // private string $disk = 'public';

    // Para bucket público en la nube
    // Las URLs son permanentes y accesibles sin autenticación
    // private string $disk = 'b2_public';

    // Para bucket privado en B2 URLs firmadas temporales
    // Las URLs expiran, nadie puede compartirlas ni guardarlas
    private string $disk = 'b2';

    // ── Listado ───────────────────────────────────────────────────────────────
    public function listado()
    {
        return ProductoResource::collection(Producto::paginate(24));
    }

    // ── Detalle ───────────────────────────────────────────────────────────────
    public function obtener($id)
    {
        return new ProductoResource(Producto::findOrFail($id));
    }

    // ── Agregar ───────────────────────────────────────────────────────────────
    public function agregar(ProductoRequest $request)
    {


        $fotoKey = null;

        if ($request->hasFile('foto')) {
            $fotoKey = $request->file('foto')->store('productos/fotos', $this->disk);
        }

        $producto = Producto::create([
            'nombre'      => $request->nombre,
            'descripcion' => $request->descripcion,
            'foto_key'    => $fotoKey,
        ]);
        return new ProductoResource($producto);
    }

    // ── Modificar ─────────────────────────────────────────────────────────────
    public function modificar(ProductoRequest $request, $id)
    {
        $producto = Producto::findOrFail($id);

        if ($request->hasFile('foto')) {
            // Borrar foto anterior del disco antes de subir la nueva
            if ($producto->foto_key) {
                Storage::disk($this->disk)->delete($producto->foto_key);
            }
            $producto->foto_key = $request->file('foto')->store('productos/fotos', $this->disk);
        }

        $producto->nombre      = $request->nombre;
        $producto->descripcion = $request->descripcion;
        $producto->save();

        return new ProductoResource($producto);
    }

    // ── Eliminar (Soft Delete) ────────────────────────────────────────────────
    // No borra la foto del disco — protege referencias en compras pasadas
    public function eliminar($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return response()->json(['message' => 'Producto eliminado correctamente.']);
    }
}