<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function publicCreate()
    {
        $produks = Produk::all();
        return view('pages.pesanan', compact('produks'));
    }

    public function publicStore(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan'  => 'required|string|min:3',
            'produk_id'       => 'required|exists:produks,id',
            'jumlah'          => 'required|integer|min:1',
            'tanggal_pesanan' => 'required|date',
        ]);

        $produk = Produk::findOrFail($validated['produk_id']);

        if ($produk->stok <= 0) {
            return back()->withErrors(['produk_id' => 'Stok produk ini habis.'])->withInput();
        }

        if ($validated['jumlah'] > $produk->stok) {
            return back()->withErrors(['jumlah' => 'Jumlah melebihi stok tersedia (maks '.$produk->stok.').'])->withInput();
        }

        Pesanan::create($validated);
        $produk->decrement('stok', $validated['jumlah']);

        return redirect()->route('pesanan.create')->with('success', 'Pesanan berhasil dikirim! Kami akan segera memprosesnya.');
    }

    public function index()
    {
        $pesanans = Pesanan::with('produk')->get();
        return view('admin.pesanans.index', compact('pesanans'));
    }

    public function create()
    {
        $produks = Produk::all();
        return view('admin.pesanans.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan'  => 'required|string|min:3',
            'produk_id'       => 'required|exists:produks,id',
            'jumlah'          => 'required|integer|min:1',
            'tanggal_pesanan' => 'required|date',
        ]);

        $produk = Produk::findOrFail($validated['produk_id']);

        if ($validated['jumlah'] > $produk->stok) {
            return back()->withErrors(['jumlah' => 'Jumlah melebihi stok tersedia (maks '.$produk->stok.').'])->withInput();
        }

        Pesanan::create($validated);
        $produk->decrement('stok', $validated['jumlah']);

        return redirect()->route('admin.pesanans.index')->with('success', 'Pesanan berhasil ditambahkan!');
    }

    public function edit(Pesanan $pesanan)
    {
        $produks = Produk::all();
        return view('admin.pesanans.edit', compact('pesanan', 'produks'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'nama_pelanggan'  => 'required|string|min:3',
            'produk_id'       => 'required|exists:produks,id',
            'jumlah'          => 'required|integer|min:1',
            'tanggal_pesanan' => 'required|date',
        ]);

        $pesanan->update($validated);

        return redirect()->route('admin.pesanans.index')->with('success', 'Pesanan berhasil diperbarui!');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();
        return redirect()->route('admin.pesanans.index')->with('success', 'Pesanan berhasil dihapus!');
    }
}
