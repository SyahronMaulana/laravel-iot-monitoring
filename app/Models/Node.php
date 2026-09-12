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

    /**
     * Latest readings for the three installed sensors: temperature, humidity,
     * and smoke/gas. The relation deliberately does not use the name `status`,
     * because nodes also have a `status` database column.
     */
    public function deviceStatus(): HasOne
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
        $deviceStatus = $this->deviceStatus;

        if (! $deviceStatus || ! $deviceStatus->online || ! $this->last_seen || $this->last_seen->lt(now()->subSeconds(60))) {
            return 'offline';
        }

        if ($deviceStatus->asap >= 1800) {
            return 'danger';
        }

        if ($deviceStatus->suhu >= 35) {
            return 'warning';
        }

        return 'normal';
    }
}
