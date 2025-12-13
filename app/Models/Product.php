<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'sku', 'current_price'];

    protected $dates = ['deleted_at'];

    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class);
    }
}
