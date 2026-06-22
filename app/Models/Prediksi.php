<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prediksi extends Model
{
    protected $fillable = [
        'menu_id',
        'tanggal',
        'hasil_prediksi',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}