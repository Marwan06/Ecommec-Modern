<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'product_id',
        'discount',
        'old_price',
        'new_price',
        'start_date',
        'end_date',
        'status'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}