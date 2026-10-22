<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commentaire extends Model
{
    use HasFactory;

    protected $table = 'commentaires';

    protected $fillable = [
        'membre_id',
        'livre_id',
        'contenu',
        'est_divulgation',
    ];

    protected function casts(): array
    {
        return ['est_divulgation' => 'boolean'];
    }

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }

    public function livre(): BelongsTo
    {
        return $this->belongsTo(Livre::class);
    }
}
