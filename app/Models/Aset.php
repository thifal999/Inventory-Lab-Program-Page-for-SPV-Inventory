<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Aset extends Model
{
    protected $fillable = [
        'nama_aset',
        'jumlah_aset',
        'jumlah_aset_rusak',
        'kategori',
        'lokasi',
        // CATATAN: lab_id sudah TIDAK ADA di sini karena sudah dihapus dari tabel
    ];

    /**
     * Relasi ke Lab (M:N) — satu aset bisa dimiliki banyak lab.
     * Untuk mengakses stok per-lab: $lab->stok_di_lab (via pivot)
     */
    public function labs(): BelongsToMany
    {
        return $this->belongsToMany(
            Lab::class,
            'lab_aset',   // Nama pivot table
            'aset_id',    // FK di pivot yang menunjuk ke Aset
            'lab_id'      // FK di pivot yang menunjuk ke Lab
        )->withPivot('stok_di_lab')->withTimestamps();
    }
    public function requests(): BelongsToMany
    {
        return $this->belongsToMany(
            RequestKebutuhan::class,
            'aset_request',
            'aset_id',
            'request_id'
        )->withPivot('jumlah_request', 'keterangan_request', 'status_item')
        ->withTimestamps();
    }
}
