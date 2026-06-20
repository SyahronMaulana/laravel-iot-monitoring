<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SensorLog extends Model
{
    /** @use HasFactory<\Database\Factories\SensorLogFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['node_id', 'suhu', 'kelembapan', 'asap', 'created_at'];

    protected function casts(): array
    {
        return [
            'suhu' => 'decimal:2',
            'kelembapan' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class);
    }
}
