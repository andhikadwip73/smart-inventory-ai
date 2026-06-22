<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Menu;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // ===== STAT CARDS =====
        $pendapatanBulanIni = Penjualan::whereMonth('tanggal', now()->month)
                                ->whereYear('tanggal', now()->year)
                                ->sum('total_harga');

        $totalOrderBulanIni = Penjualan::whereMonth('tanggal', now()->month)
                                ->whereYear('tanggal', now()->year)
                                ->count();

        // ===== RIWAYAT TRANSAKSI =====
        $penjualans = Penjualan::with('menu')
                        ->latest('tanggal')
                        ->take(15)
                        ->get();

        // ===== MENU TERLARIS =====
        $menuTerlaris = Penjualan::with('menu')
                        ->selectRaw('menu_id, SUM(jumlah) as total_terjual')
                        ->groupBy('menu_id')
                        ->orderByDesc('total_terjual')
                        ->take(5)
                        ->get();

        // ===== GRAFIK 7 HARI TERAKHIR =====
        $chartPendapatan = [];
        $chartOrder      = [];
        $chartLabels     = [];

        $hariMap = [
            'Sun' => 'Min',
            'Mon' => 'Sen',
            'Tue' => 'Sel',
            'Wed' => 'Rab',
            'Thu' => 'Kam',
            'Fri' => 'Jum',
            'Sat' => 'Sab',
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date          = now()->subDays($i);
            $chartLabels[] = $hariMap[$date->format('D')];
            $chartPendapatan[] = Penjualan::whereDate('tanggal', $date->toDateString())->sum('total_harga');
            $chartOrder[]      = Penjualan::whereDate('tanggal', $date->toDateString())->count();
        }

        // ===== MENU TERLARIS (untuk stat card) =====
        $menuTerlarisTop = $menuTerlaris->first();

        return view('reports.index', compact(
            'pendapatanBulanIni',
            'totalOrderBulanIni',
            'penjualans',
            'menuTerlaris',
            'menuTerlarisTop',
            'chartLabels',
            'chartPendapatan',
            'chartOrder'
        ));
    }
}