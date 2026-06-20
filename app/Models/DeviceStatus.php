<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceStatus extends Model
{
    /** @use HasFactory<\Database\Factories\DeviceStatusFactory> */
    use HasFactory;

    protected $fillable = ['node_id', 'suhu', 'kelembapan', 'asap', 'online', 'last_update'];

    protected function casts(): array
    {
        return [
            'online' => 'boolean',
            'last_update' => 'datetime',
        ];
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class);
    }
}
