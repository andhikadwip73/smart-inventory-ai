<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Prediksi;
use App\Services\PrediksiService;
use Carbon\Carbon;

class StockController extends Controller
{
    protected PrediksiService $prediksiService;

    public function __construct(PrediksiService $prediksiService)
    {
        $this->prediksiService = $prediksiService;
    }

    public function index()
    {
        $menus = Menu::orderBy('id')->get();

        // Generate & ambil prediksi terbaru
        $prediksiDisplay = $this->prediksiService->getPrediksiDisplay();
        $prediksiItems   = collect($prediksiDisplay->items);
        $akurasi         = $prediksiDisplay->akurasi;

        return view('stock.index', compact('menus', 'prediksiItems', 'akurasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_menu'    => 'required',
            'kategori'     => 'required',
            'harga'        => 'required|numeric',
            'stok'         => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        $menu = Menu::findOrFail($id);
        $menu->update($request->only([
            'nama_menu', 'kategori', 'harga', 'stok', 'stok_minimum'
        ]));

        return redirect()->route('stock.index')
            ->with('success', 'Data menu berhasil diperbarui.');
    }

    // Terapkan rekomendasi AI ke stok
    public function applyAi()
    {
        $besok        = Carbon::now()->addDay()->toDateString();
        $prediksiData = Prediksi::where('tanggal', $besok)->with('menu')->get();

        if ($prediksiData->isEmpty()) {
            app(PrediksiService::class)->generatePrediksi();
            $prediksiData = Prediksi::where('tanggal', $besok)->with('menu')->get();
        }

        foreach ($prediksiData as $p) {
            if ($p->menu) {
                $p->menu->update(['stok' => $p->hasil_prediksi]);
            }
        }

        return redirect()->route('stock.index')
            ->with('success', 'Stok berhasil diperbarui sesuai rekomendasi AI!');
    }

    // Terapkan stok custom
    public function applyCustom(Request $request)
    {
        $request->validate([
            'stok_custom'   => 'required|array',
            'stok_custom.*' => 'integer|min:0',
        ]);

        foreach ($request->stok_custom as $menuId => $jumlah) {
            Menu::where('id', $menuId)->update(['stok' => $jumlah]);
        }

        return redirect()->route('stock.index')
            ->with('success', 'Stok custom berhasil diterapkan!');
    }
}