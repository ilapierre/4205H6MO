<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ClassementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'genre' => $this->genre,
            'resume' => $this->resume,
            'votes' => $this->votes_count,
            'url' => route('livres.show', $this->id),
            'image_url' => $this->image_path
                ? Storage::disk(config('filesystems.uploads'))->url($this->image_path)
                : null,
            'auteur' => $this->whenLoaded('auteur', fn () => [
                'id' => $this->auteur->id,
                'nom' => $this->auteur->nom,
            ]),
        ];
    }
}
