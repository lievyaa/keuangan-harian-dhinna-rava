<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'keterangan',
        'jumlah',
        'jenis',
        'tanggal'
    ];

    // Casting biar tanggal otomatis format date
    protected $casts = [
        'tanggal' => 'date',
    ];
}