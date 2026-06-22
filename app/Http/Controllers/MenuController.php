<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Menampilkan daftar menu
     */
    public function index()
    {
        $menus = Menu::orderBy('id', 'desc')->get();

        return view('menu.index', compact('menus'));
    }

    /**
     * Menampilkan form tambah menu
     */
    public function create()
    {
        return view('menu.create');
    }

    /**
     * Menyimpan menu baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
        ]);

        Menu::create([
            'nama_menu' => $request->nama_menu,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
        ]);

        return redirect()->route('menus.index')
                         ->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail menu
     */
    public function show(Menu $menu)
    {
        return view('menu.show', compact('menu'));
    }

    /**
     * Menampilkan form edit
     */
    public function edit(Menu $menu)
    {
        return view('menu.edit', compact('menu'));
    }

    /**
     * Mengupdate data menu
     */
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
        ]);

        $menu->update([
            'nama_menu' => $request->nama_menu,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
        ]);

        return redirect()->route('menus.index')
                         ->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Menghapus menu
     */
    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('menus.index')
                         ->with('success', 'Menu berhasil dihapus.');
    }
}