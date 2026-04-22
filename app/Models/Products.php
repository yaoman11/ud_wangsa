<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;
    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $fillable = [
        'master_product_id',
        'description',
        'price',
        'stock',
        'image_path'
    ];

    public function masterProduct()
    {
        return $this->belongsTo(MasterProduct::class, 'master_product_id');
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItems::class, 'products_id');
    }
    public function productProductions()
    {
        return $this->hasMany(ProductProduction::class, 'product_id');
    }
}
