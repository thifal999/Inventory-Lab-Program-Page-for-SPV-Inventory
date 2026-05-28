<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lab extends Model
{
    protected $primaryKey = 'lab_id';

    protected $fillable = ['nama_lab', 'kapasitas'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'lab_id', 'lab_id');
    }

    public function pcs(): HasMany
    {
        return $this->hasMany(Pc::class, 'lab_id', 'lab_id');
    }

    public function asets(): HasMany
    {
        return $this->hasMany(Aset::class, 'lab_id', 'lab_id');
    }
}
