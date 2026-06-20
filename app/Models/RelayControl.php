<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RelayControl extends Model
{
    /** @use HasFactory<\Database\Factories\RelayControlFactory> */
    use HasFactory;

    protected $fillable = ['blower', 'sirine', 'updated_by'];

    protected function casts(): array
    {
        return [
            'blower' => 'boolean',
            'sirine' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
