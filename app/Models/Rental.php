<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Drone;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'drone_id',
    'start_date',
    'end_date',
    'total_price',
    'status',
    'payment_proof',
    // TAMBAHKAN KOLOM BARU DI BAWAH INI:
    'identity_name', 
    'whatsapp',
    'address',
    'identity_photo',
    'penalty',
    'actual_return_date',
];

    // Relasi: Rental ini dimiliki oleh siapa (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Rental ini menyewa drone yang mana
    public function drone()
    {
        return $this->belongsTo(Drone::class);
    }
}