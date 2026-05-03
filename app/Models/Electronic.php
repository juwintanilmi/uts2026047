<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Electronic extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'brand',
        'stok',
        'harga',
    ];
}
