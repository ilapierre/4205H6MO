<?php

namespace App\Models;

use App\Enums\StatutLivre;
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
        'statut',
        'date_lecture',
        'image_path',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'date_lecture' => 'date',
            'statut' => StatutLivre::class
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
