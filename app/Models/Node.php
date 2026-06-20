<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Node extends Model
{
    /** @use HasFactory<\Database\Factories\NodeFactory> */
    use HasFactory;

    protected $fillable = [
        'node_id',
        'nama_node',
        'lokasi',
        'deskripsi',
        'status',
        'last_seen',
    ];

    protected function casts(): array
    {
        return [
            'last_seen' => 'datetime',
        ];
    }

    public function status(): HasOne
    {
        return $this->hasOne(DeviceStatus::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(SensorLog::class);
    }

    public function commands(): HasMany
    {
        return $this->hasMany(Command::class);
    }

    public function alarms(): HasMany
    {
        return $this->hasMany(AlarmLog::class);
    }

    public function computedStatus(): string
    {
        if (! $this->status || ! $this->status->online || ! $this->last_seen || $this->last_seen->lt(now()->subSeconds(60))) {
            return 'offline';
        }

        if ($this->status->asap >= 1800) {
            return 'danger';
        }

        if ($this->status->suhu >= 35) {
            return 'warning';
        }

        return 'normal';
    }
}
