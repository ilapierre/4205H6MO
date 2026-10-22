<?php

namespace App\Models;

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
    ];

    protected function casts(): array
    {
        return [
            'date_lecture' => 'date',
            'statut' => 'string'
        ];
    }

    const STATUTS = [
        'propose'  => 'Proposé',
        'approuve' => 'Approuvé',
        'refuse'   => 'Refusé',
    ];

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Auteur::class);
    }
}
