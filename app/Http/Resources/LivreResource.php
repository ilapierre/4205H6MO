<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class LivreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'resume' => $this->resume,
            'genre' => $this->genre,
            'statut' => $this->statut,
            'date_lecture' => $this->date_lecture?->toISOString(),
            'image_url' => $this->image_path
                ? Storage::disk('public')->url($this->image_path)
                : null,
            'auteur' => $this->whenLoaded('auteur', fn () => [
                'id' => $this->auteur->id,
                'nom' => $this->auteur->nom,
            ]),
            'user' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ]),
        ];
    }
}
