<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

/* TODO: Migrer les colonnes de `Membre` dans `User` */

class Membre extends Model
{
    use HasFactory;

    protected $table = 'membres';

    protected $fillable = [
        'nom',
        'courriel',
        'mot_de_passe',
        'est_admin',
    ];

    protected function casts(): array
    {
        return [
            'est_admin'   => 'boolean',
            'mot_de_passe' => 'hashed',
        ];
    }

    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class);
    }
}
