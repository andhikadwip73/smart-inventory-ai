<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Penjualan;
use App\Services\PrediksiService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected PrediksiService $prediksiService;

    public function __construct(PrediksiService $prediksiService)
    {
        $this->prediksiService = $prediksiService;
    }

    public function index(Request $request)
    {
        // ===== FILTER PERIODE =====
        $filter = $request->get('filter', 'this_week');

        switch ($filter) {
            case 'last_month':
                $startDate = Carbon::now()->subMonth()->startOfMonth();
                $endDate   = Carbon::now()->subMonth()->endOfMonth();
                break;
            case 'this_month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate   = Carbon::now()->endOfMonth();
                break;
            case 'this_week':
            default:
                $startDate = Carbon::now()->startOfWeek(Carbon::MONDAY);
                $endDate   = Carbon::now()->endOfWeek(Carbon::SUNDAY);
                break;
        }

        // ===== TOTAL STOCK =====
        $totalStock = Menu::sum('stok') ?? 0;

        // ===== TOTAL ORDERS SESUAI FILTER =====
        $totalOrders = Penjualan::whereBetween('tanggal', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ])->count() ?? 0;

        // ===== STOCK CHART: 7 hari dalam periode =====
        $chartData = [];
        $hariMap   = [
            'Sun' => 'Min', 'Mon' => 'Sen', 'Tue' => 'Sel',
            'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab',
        ];

        // Ambil 7 hari dari startDate
        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);

            $out = Penjualan::whereDate('tanggal', $date->toDateString())
                        ->sum('jumlah') ?? 0;

            $in = round($totalStock / 7);

            $chartData[] = [
                'label' => $hariMap[$date->format('D')],
                'in'    => $in,
                'out'   => $out,
            ];
        }

        // ===== AI PREDICTION =====
        $prediksi = $this->prediksiService->getPrediksiDisplay();

        // ===== CAUTION =====
        $cautions = Menu::whereColumn('stok', '<', 'stok_minimum')->get();

        return view('dashboard', compact(
            'totalStock',
            'totalOrders',
            'chartData',
            'prediksi',
            'cautions',
            'filter'
        ));
    }
}