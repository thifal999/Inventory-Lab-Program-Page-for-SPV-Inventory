<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const ROLE_SPV_INVENTORY = 'SPV Inventory';

    protected $primaryKey = 'user_id';

    protected $guarded = ['user_id'];

    public function lab()
    {
        return $this->belongsTo(Lab::class, 'lab_id', 'lab_id');
    }

    public function isSpvInventory(): bool
    {
        return $this->role === self::ROLE_SPV_INVENTORY;
    }
}
