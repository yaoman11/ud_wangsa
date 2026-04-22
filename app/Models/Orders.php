<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;
    protected $primaryKey = 'invoice_number';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'invoice_number',
        'order_date',
        'delivery_date',
        'status',
        'total_price',
        'payment_method',
        'payment_proof',
        'customers_id',
        'public_order_id',
        'order_address',
        'order_phone'
    ];
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customers_id');
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItems::class, 'orders_invoice_number', 'invoice_number');
    }
    public function deliveryNote()
    {
        return $this->belongsToMany(DeliveryNote::class, 'delivery_note_order', 'order_invoice_number', 'delivery_note_id', 'invoice_number', 'id')
                ->withPivot('proof_image', 'status')
                ->withTimestamps();;
    }
    public function publicOrder()
    {
        return $this->belongsTo(PublicOrder::class, 'public_order_id');
    }
}
