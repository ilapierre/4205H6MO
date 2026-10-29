<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RetraitProposition extends Model
{
    use HasFactory;

    protected $table = 'retraits_propositions';

    protected $fillable = [
        'livre_id',
        'admin_id',
        'date_retrait',
        'raison',
    ];

    protected function casts(): array
    {
        return ['date_retrait' => 'datetime'];
    }

    public function livre(): BelongsTo
    {
        return $this->belongsTo(Livre::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }
}
