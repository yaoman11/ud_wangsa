<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItems extends Model
{
    use HasFactory;
    protected $fillable = ['orders_invoice_number', 'products_id', 'quantity', 'price'];

    public function order()
    {
        return $this->belongsTo(Orders::class, 'orders_invoice_number', 'invoice_number');
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'products_id');
    }
}
