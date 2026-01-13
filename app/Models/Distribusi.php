<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distribusi extends Model
{
    protected $fillable = [
        'product_id',
        'jumlah',
        'tujuan',
        'status',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
