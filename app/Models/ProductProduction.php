<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductProduction extends Model
{
    use HasFactory;
    protected $table = 'product_production';
    protected $fillable = [
        'product_id',
        'production_id',
        'quantity',
        'expired_date'
    ];

    public function product()
    {
        return $this->belongsTo(Products::class);
    }

    public function production()
    {
        return $this->belongsTo(Production::class, 'production_id');
    }
}
