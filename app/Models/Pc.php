<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pc extends Model
{
    protected $fillable = [
        'lab_id', 'nomor_pc', 'nama_pc', 'status_pc',
        'processor', 'ram', 'ssd', 'vga', 'motherboard', 'cpu_fan', 'keterangan',
    ];

    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class, 'lab_id', 'lab_id');
    }
}
