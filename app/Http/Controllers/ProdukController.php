<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukController extends Controller
{
    // ========== PUBLIC PAGES ==========
    public function index()
    {
        $produks = Produk::all();
        return view('pages.home', compact('produks'));
    }

    public function show(Produk $produk)
    {
        $terkait = Produk::where('id', '!=', $produk->id)->take(3)->get();
        return view('pages.detail', compact('produk', 'terkait'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|min:3',
            'email'   => 'required|email',
            'pesan'   => 'required|string|min:10',
        ]);
        return back()->with('success', 'Pesan berhasil dikirim! Kami akan segera merespon.');
    }

    // ========== ADMIN PAGES ==========
    public function dashboard()
    {
        $totalProduk = Produk::count();
        $produks = Produk::all();
        return view('admin.dashboard', compact('totalProduk', 'produks'));
    }

    public function adminIndex()
    {
        $produks = Produk::all();
        return view('admin.produks.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar'     => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_produk'=> 'required|string|min:3',
            'bahan'      => 'required|string|min:2',
            'harga'      => 'required|numeric|min:0',
            'pengrajin'  => 'required|string|min:3',
            'stok'       => 'required|integer|min:0',
        ]);

        $filename = $request->file('gambar')->getClientOriginalName();
        $path = $request->file('gambar')->storeAs('produks', $filename, 'public');

        Produk::create([
            'gambar'      => 'produks/' . $filename,
            'nama_produk' => $request->nama_produk,
            'bahan'       => $request->bahan,
            'harga'       => $request->harga,
            'pengrajin'   => $request->pengrajin,
            'stok'        => $request->stok,
        ]);

        return redirect()->route('admin.produks.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Produk $produk)
    {
        return view('admin.produks.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_produk'=> 'required|string|min:3',
            'bahan'      => 'required|string|min:2',
            'harga'      => 'required|numeric|min:0',
            'pengrajin'  => 'required|string|min:3',
            'stok'       => 'required|integer|min:0',
        ]);

        $data = $request->only(['nama_produk', 'bahan', 'harga', 'pengrajin', 'stok']);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $filename = $request->file('gambar')->getClientOriginalName();
            $path = $request->file('gambar')->storeAs('produks', $filename, 'public');
            $data['gambar'] = 'produks/' . $filename;
        }

        $produk->update($data);

        return redirect()->route('admin.produks.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }
        $produk->delete();
        return redirect()->route('admin.produks.index')->with('success', 'Produk berhasil dihapus!');
    }

    public function exportPdf()
    {
        $produks = Produk::all();
        $pdf = Pdf::loadView('admin.produks.pdf', compact('produks'));
        return $pdf->download('laporan-produk-kerajinan.pdf');
    }
}
