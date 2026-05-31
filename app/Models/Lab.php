<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lab extends Model
{
    protected $primaryKey = 'lab_id';

    protected $fillable = ['nama_lab', 'kapasitas'];

    /**
     * Relasi ke User (1:M) — satu lab punya banyak pengurus
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'lab_id', 'lab_id');
    }

    /**
     * Relasi ke PC (1:M) — satu lab punya banyak PC
     */
    public function pcs(): HasMany
    {
        return $this->hasMany(Pc::class, 'lab_id', 'lab_id');
    }

    /**
     * Relasi ke Aset (M:N) — satu lab punya banyak aset,
     * dan satu aset bisa dimiliki banyak lab.
     * Kolom ekstra 'stok_di_lab' bisa diakses via $aset->pivot->stok_di_lab
     */
    public function asets(): BelongsToMany
    {
        return $this->belongsToMany(
            Aset::class,
            'lab_aset',   // Nama pivot table
            'lab_id',     // FK di pivot yang menunjuk ke Lab
            'aset_id'     // FK di pivot yang menunjuk ke Aset
        )->withPivot('stok_di_lab')->withTimestamps();
    }
}
