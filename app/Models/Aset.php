<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aset extends Model
{
    protected $fillable = [
        'lab_id', 'nama_aset', 'jumlah_aset', 'jumlah_aset_rusak', 'kategori', 'lokasi',
    ];

    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class, 'lab_id', 'lab_id');
    }
}
