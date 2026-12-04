<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Livre extends Model
{
    use HasFactory;

    protected $table = 'livres';

    protected $fillable = [
        'titre',
        'resume',
        'genre',
        'auteur_id',
        'date_lecture',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'date_lecture' => 'date',
        ];
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Auteur::class);
    }

    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}
