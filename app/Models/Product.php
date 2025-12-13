<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    protected $fillable = ['name', 'sku', 'current_price'];

    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class);
    }
}
