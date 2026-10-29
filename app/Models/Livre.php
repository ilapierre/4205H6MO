<?php

namespace App\Models;

use App\Enums\StatutLivre;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Livre extends Model
{
    use HasFactory;

    protected $table = 'livres';

    protected $fillable = [
        'titre',
        'resume',
        'genre',
        'auteur_id',
        'statut',
        'date_lecture',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'date_lecture' => 'date',
            'statut' => StatutLivre::class
        ];
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Auteur::class);
    }
}
