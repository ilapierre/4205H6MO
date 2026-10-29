<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    use HasFactory;

    protected $table = 'votes';

    protected $fillable = [
        'membre_id',
        'livre_id',
        'date_vote',
    ];

    protected function casts(): array
    {
        return ['date_vote' => 'datetime'];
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
