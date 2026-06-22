<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';

    protected $fillable = [
        'nama_menu',
        'kategori',
        'harga',
        'stok',
        'stok_minimum',
    ];

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }
}