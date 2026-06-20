<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlarmLog extends Model
{
    /** @use HasFactory<\Database\Factories\AlarmLogFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['node_id', 'jenis_alarm', 'nilai', 'pesan', 'created_at'];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class);
    }
}
