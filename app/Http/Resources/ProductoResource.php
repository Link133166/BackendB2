<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'id'    => $this->id,
            'nombre'    => $this->nombre,
            'descripcion'   => $this->descripcion,
            'foto_url'  => $this->generarFotoUrl(),
            'created_at' => $this->created_at,
        ];
    }

    private function generarFotoUrl(): ?string
    {
        if (!$this->foto_key) return null;

        return Storage::disk('b2')->temporaryUrl(
            $this->foto_key,
            now()->addMinutes(30)
        );
    }
}
