<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestKebutuhan extends Model
{
    use HasFactory;

    protected $table = 'request_kebutuhans';

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'aset_id', 'id');
    }
}
