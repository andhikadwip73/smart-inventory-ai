<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualans';

    protected $fillable = [
        'menu_id',
        'jumlah',
        'tanggal',
        'total_harga',
        'status',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}