<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number','customer_name','customer_email', 'product_id',
        'product_name','quantity','price','total','status','images'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price'    => 'decimal:2',
        'total'    => 'decimal:2',
        'images'    => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class);
    }
}
