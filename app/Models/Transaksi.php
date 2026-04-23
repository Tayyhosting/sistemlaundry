<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'user_id', // Penting agar tidak error Integrity Constraint
        'nama_cust', 
        'no_hp', 
        'alamat', 
        'nama_layanan', 
        'harga', 
        'kuantitas', 
        'unit', 
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}