<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Menampilkan halaman Input Orders
     */
    public function index()
    {
        $menus = Menu::orderBy('nama_menu')->get();

        $orderHistory = Penjualan::with('menu')
            ->latest()
            ->take(10)
            ->get();

        $lastOrder = Penjualan::latest()->first();

        $nextNumber = $lastOrder
            ? $lastOrder->id + 1
            : 1;

        return view('order.index', compact(
            'menus',
            'orderHistory',
            'nextNumber'
        ));
    }

    /**
     * Simpan order baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {

            foreach ($request->items as $item) {

                $menu = Menu::findOrFail($item['menu_id']);

                // cek stok
                if ($menu->stok < $item['jumlah']) {

                    DB::rollBack();

                    return back()->with(
                        'error',
                        "Stok {$menu->nama_menu} tidak mencukupi."
                    );
                }

                $subtotal = $menu->harga * $item['jumlah'];

                Penjualan::create([
                    'tanggal'     => now()->toDateString(),
                    'menu_id'     => $menu->id,
                    'jumlah'      => $item['jumlah'],
                    'total_harga' => $subtotal,
                    'status'      => 'completed',
                ]);

                // kurangi stok
                $menu->decrement('stok', $item['jumlah']);
            }

            DB::commit();

            return redirect()
                ->route('orders.index')
                ->with('success', 'Order berhasil disimpan.');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Terjadi kesalahan saat menyimpan order.'
            );
        }
    }

    /**
     * Update status order
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,completed'
        ]);

        $order = Penjualan::findOrFail($id);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with(
            'success',
            'Status order berhasil diperbarui.'
        );
    }
}