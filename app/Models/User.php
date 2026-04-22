<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;

class User extends Authenticatable
{
    public $timestamps = true;
    protected $fillable = [
        'name',
        'username',
        'password',
        'email',
        'phone_number',
        'role',
        'created_at',
        'updated_at',
    ];
    public function deliveryNotes()
    {
        return $this->hasMany(DeliveryNote::class, 'courier_id');
    }
}
