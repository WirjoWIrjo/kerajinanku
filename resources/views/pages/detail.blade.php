@extends('layouts.public')
@section('title', $produk->nama_produk . ' - KerajinanKu')

@section('content')
<!-- BREADCRUMB -->
<section style="background:#f1f5f9;padding:20px 0">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="background:none;padding:0;font-size:.88rem">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:#4f46e5;text-decoration:none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('home') }}#produk" style="color:#4f46e5;text-decoration:none">Produk</a></li>
                <li class="breadcrumb-item active" style="color:#64748b">{{ $produk->nama_produk }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- DETAIL PRODUK -->
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div style="border-radius:16px;overflow:hidden;box-shadow:0 8px 30px rgba(0,0,0,0.1)">
                    <img src="{{ Storage::url($produk->gambar) }}" alt="{{ $produk->nama_produk }}" style="width:100%;height:450px;object-fit:cover">
                </div>
            </div>
            <div class="col-lg-6">
                <span style="background:#eef2ff;color:#4f46e5;font-size:.78rem;padding:5px 14px;border-radius:20px;font-weight:500">{{ $produk->bahan }}</span>
                <h1 style="font-weight:800;font-size:2rem;margin-top:12px;margin-bottom:0">{{ $produk->nama_produk }}</h1>
                <p style="color:#6366f1;font-weight:700;font-size:1.6rem;margin-top:8px">Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>

                <div style="border-top:1px solid #e2e8f0;margin:20px 0;padding-top:20px">
                    <div class="d-flex gap-3 mb-3">
                        <div style="min-width:40px;height:40px;background:#eef2ff;border-radius:10px;display:flex;align-items:center;justify-content:center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#4f46e5" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <p style="font-size:.82rem;color:#64748b;margin:0">Pengrajin</p>
                            <p style="font-weight:600;margin:0">{{ $produk->pengrajin }}</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div style="min-width:40px;height:40px;background:#fef3c7;border-radius:10px;display:flex;align-items:center;justify-content:center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div>
                            <p style="font-size:.82rem;color:#64748b;margin:0">Bahan</p>
                            <p style="font-weight:600;margin:0">{{ $produk->bahan }}</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div style="min-width:40px;height:40px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p style="font-size:.82rem;color:#64748b;margin:0">Stok</p>
                            @if($produk->stok > 0)
                                <p style="font-weight:600;margin:0;color:#16a34a">Tersedia ({{ $produk->stok }})</p>
                            @else
                                <p style="font-weight:600;margin:0;color:#ef4444">Habis</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 mt-4">
                    @if($produk->stok > 0)
                        <a href="{{ route('pesanan.create') }}?produk={{ $produk->id }}" style="background:#4f46e5;color:#fff;padding:12px 28px;border-radius:10px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                            Beli Sekarang
                        </a>
                    @else
                        <span style="background:#94a3b8;color:#fff;padding:12px 28px;border-radius:10px;font-weight:600;display:inline-flex;align-items:center;gap:8px;cursor:not-allowed">
                            Stok Habis
                        </span>
                    @endif
                    <a href="{{ route('contact') }}" style="background:transparent;color:#4f46e5;padding:12px 28px;border-radius:10px;font-weight:600;border:2px solid #4f46e5;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
                        Hubungi Penjual
                    </a>
                    <a href="{{ route('home') }}#produk" style="background:transparent;color:#64748b;padding:12px 28px;border-radius:10px;font-weight:600;border:2px solid #e2e8f0;text-decoration:none">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PRODUK TERKAIT -->
@if($terkait->count())
<section class="section" style="background:#f1f5f9">
    <div class="container">
        <div class="section-header">
            <h2>Produk Terkait</h2>
            <p>Lihat juga kerajinan lain yang mungkin anda suka</p>
            <div class="underline"></div>
        </div>
        <div class="row">
            @foreach($terkait as $item)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card card-produk h-100">
                    <img src="{{ Storage::url($item->gambar) }}" class="card-img-top" alt="{{ $item->nama_produk }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $item->nama_produk }}</h5>
                            <span class="badge-bahan">{{ $item->bahan }}</span>
                        </div>
                        <p class="text-muted small mb-2">{{ $item->pengrajin }}</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <p class="harga mb-0">Rp{{ number_format($item->harga, 0, ',', '.') }}</p>
                            <a href="{{ route('produk.show', $item->id) }}" class="btn-detail">Detail &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
