<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Drone extends Model
{
    use SoftDeletes;
    use HasFactory;

    // Menentukan kolom mana saja yang boleh diisi secara massal
    protected $fillable = [
    'category_id',
    'name',
    'brand',
    'price_per_day',
    'status',
    'description', // PASTIKAN BARIS INI ADA
    'photo'
];
    // Relasi: Satu drone memiliki satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Satu drone bisa memiliki banyak riwayat rental
    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}