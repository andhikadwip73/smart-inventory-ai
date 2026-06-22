<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penjualan;
use Carbon\Carbon;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $menuPola = [
            // [menu_id => base, var, harga]
            1  => ['base' => 12, 'var' => 4, 'harga' => 15000], // Ayam Geprek Original
            2  => ['base' => 7,  'var' => 3, 'harga' => 16000], // Ayam Geprek Keju
            3  => ['base' => 15, 'var' => 5, 'harga' => 17000], // Ayam Geprek Sambal Matah (terlaris)
            4  => ['base' => 5,  'var' => 2, 'harga' => 14000], // Ayam Crispy
            5  => ['base' => 4,  'var' => 2, 'harga' => 18000], // Ayam Bakar
            6  => ['base' => 18, 'var' => 4, 'harga' => 5000],  // Nasi Putih (terlaris)
            7  => ['base' => 14, 'var' => 4, 'harga' => 5000],  // Es Teh (terlaris minuman)
            8  => ['base' => 10, 'var' => 3, 'harga' => 7000],  // Es Jeruk
            9  => ['base' => 5,  'var' => 2, 'harga' => 4000],  // Teh Hangat
            10 => ['base' => 4,  'var' => 2, 'harga' => 3000],  // Air Mineral
        ];

        $data = [];

        for ($i = 90; $i >= 1; $i--) {
            $tanggal   = Carbon::now()->subDays($i)->toDateString();
            $dayOfWeek = Carbon::parse($tanggal)->dayOfWeek;

            // Weekend lebih ramai 40%
            $isWeekend  = in_array($dayOfWeek, [0, 6]);
            $multiplier = $isWeekend ? 1.4 : 1.0;

            // Tren naik 0.5% per hari (simulasi bisnis yang berkembang)
            $trendFactor = 1 + ((90 - $i) * 0.005);

            foreach ($menuPola as $menuId => $pola) {
                $jumlah = round(
                    ($pola['base'] + rand(-$pola['var'], $pola['var']))
                    * $multiplier
                    * $trendFactor
                );
                $jumlah     = max(1, $jumlah);
                $totalHarga = $jumlah * $pola['harga'];

                $data[] = [
                    'menu_id'     => $menuId,
                    'tanggal'     => $tanggal,
                    'jumlah'      => $jumlah,
                    'total_harga' => $totalHarga,
                    'status'      => 'completed',
                    'created_at'  => Carbon::parse($tanggal)->setTime(rand(8, 20), rand(0, 59)),
                    'updated_at'  => Carbon::parse($tanggal)->setTime(rand(8, 20), rand(0, 59)),
                ];
            }
        }

        // Insert per batch 100
        foreach (array_chunk($data, 100) as $chunk) {
            Penjualan::insert($chunk);
        }

        $this->command->info('✅ Berhasil! Total: ' . count($data) . ' records (90 hari × 10 menu)');
    }
}