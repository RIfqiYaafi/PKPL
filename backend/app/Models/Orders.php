<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class orders extends Model
{
    use HasFactory;
    public $timestamps = false;
    // Menentukan kolom yang boleh diisi (mass assignment)
    protected $fillable = ['user_id', 'harga'];

    /**
     * Relasi antara Order dan User (Customer)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id', 'id'); // Pastikan model User sesuai dengan nama model yang Anda gunakan untuk pengguna
    }

    /**
     * Relasi antara Order dan OrderDetail
     */
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
