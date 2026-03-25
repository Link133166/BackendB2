<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Http\Requests\PerfilRequest;
use App\Http\Resources\PerfilResource;
use Illuminate\Support\Facades\Storage;

class PerfilController extends Controller
{
    private string $disk = 'b2';

    // GET /api/perfil
    public function obtener()
    {
        $perfil = Perfil::first();

        if (!$perfil) {
            return response()->json(['message' => 'Perfil no encontrado.'], 404);
        }

        return new PerfilResource($perfil);
    }

    // POST /api/perfil
    public function actualizar(PerfilRequest $request, $id)
    {
        $perfil = Perfil::findOrFail($id);

        $fotoKey = $perfil->foto_key ?? null;

        if ($request->hasFile('foto')) {
            if ($fotoKey) {
                Storage::disk($this->disk)->delete($fotoKey);
            }
            $fotoKey = $request->file('foto')->store('perfil/fotos', $this->disk);
        }

        $perfil->nombre   = $request->nombre;
        $perfil->foto_key = $fotoKey;
        $perfil->save();

        return new PerfilResource($perfil);
    }
}