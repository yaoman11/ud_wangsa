<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicOrder extends Model
{
    protected $table = 'public_orders';

    protected $fillable = [
        'name',
        'phone_number',
        'converted_to_order',
    ];

    public function orders()
    {
        return $this->hasMany(Orders::class, 'public_order_id');
    }
}
