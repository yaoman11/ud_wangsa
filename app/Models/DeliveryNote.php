<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryNote extends Model
{
    use HasFactory;
    protected $table = 'delivery_notes';
    protected $fillable = ['invoice_number', 'courier_id', 'delivery_date'];
    public function orders()
    {
        return $this->belongsToMany(Orders::class, 'delivery_note_order', 'delivery_note_id', 'order_invoice_number', 'id', 'invoice_number')
        ->withPivot('proof_image', 'status')
        ->withTimestamps();
    }
    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }
}
