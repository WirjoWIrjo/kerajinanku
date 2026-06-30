@extends('layouts.public')
@section('title', 'Beranda - KerajinanKu')

@section('content')
<!-- HERO -->
<section class="hero" id="home">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=500&h=500&fit=crop" alt="Kerajinan" class="hero-photo mb-4">
            </div>
            <div class="col-lg-6">
                <h1 class="title">Kerajinan Tangan<br>Karya Seni Nusantara</h1>
                <p class="subtitle">Handmade with Love</p>
                <p class="desc">Temukan koleksi kerajinan tangan unik dan berkualitas tinggi yang dibuat dengan penuh dedikasi oleh pengrajin lokal Indonesia. Setiap karya memiliki cerita dan keunikan tersendiri.</p>
                <div class="d-flex gap-3 mt-4 flex-wrap">
                    <a href="#produk" class="btn-primary-custom">Lihat Koleksi &rarr;</a>
                    <a href="{{ route('about') }}" class="btn-outline-custom">Tentang Kami</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PRODUK -->
<section class="section" id="produk">
    <div class="container">
        <div class="section-header">
            <h2>Produk Kerajinan Tangan</h2>
            <p>Koleksi terbaik dari pengrajin lokal pilihan</p>
            <div class="underline"></div>
        </div>
        <div class="row">
            @forelse ($produks as $produk)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card card-produk h-100">
                    <img src="{{ Storage::url($produk->gambar) }}" class="card-img-top" alt="{{ $produk->nama_produk }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $produk->nama_produk }}</h5>
                            <span class="badge-bahan">{{ $produk->bahan }}</span>
                        </div>
                        <p class="text-muted small mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="vertical-align:-2px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ $produk->pengrajin }}
                        </p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <p class="harga mb-0">Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
                            <div class="d-flex align-items-center gap-2">
                                @if($produk->stok <= 0)
                                    <span style="background:#fef2f2;color:#ef4444;font-size:.72rem;padding:4px 10px;border-radius:20px;font-weight:500">Habis</span>
                                @endif
                                <a href="{{ route('produk.show', $produk->id) }}" class="btn-detail">Detail &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="none" viewBox="0 0 24 24" stroke="#c7d2fe" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <p class="text-muted mt-3">Belum ada produk tersedia.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- STATISTIK -->
<section class="section" id="statistik" style="background:linear-gradient(135deg,#eef2ff,#e0e7ff)">
    <div class="container">
        <div class="section-header">
            <h2>Angka Kami</h2>
            <p>Dipercaya oleh ribuan pelanggan di seluruh Indonesia</p>
            <div class="underline"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="number">{{ \App\Models\Produk::count() }}</div>
                    <div class="label">Total Produk</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="number">500+</div>
                    <div class="label">Pelanggan Puas</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="number">50+</div>
                    <div class="label">Pengrajin Mitra</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="number">30+</div>
                    <div class="label">Kota Terjangkau</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG RINGKASAN -->
<section class="section" id="tentang">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=600&h=400&fit=crop" alt="Tentang Kami" style="width:100%;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,0.1)">
            </div>
            <div class="col-lg-6">
                <h2 style="font-weight:800;font-size:1.8rem">Mengapa Memilih KerajinanKu?</h2>
                <div class="underline mb-4" style="margin-left:0"></div>
                <div class="d-flex gap-3 mb-3">
                    <div style="min-width:44px;height:44px;background:#eef2ff;border-radius:10px;display:flex;align-items:center;justify-content:center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#4f46e5" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h6 style="font-weight:700">100% Handmade</h6>
                        <p class="text-muted mb-0" style="font-size:.88rem">Semua produk dibuat langsung oleh tangan pengrajin lokal pilihan.</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <div style="min-width:44px;height:44px;background:#fef3c7;border-radius:10px;display:flex;align-items:center;justify-content:center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <div>
                        <h6 style="font-weight:700">Kualitas Premium</h6>
                        <p class="text-muted mb-0" style="font-size:.88rem">Bahan pilihan dan proses pengecekan kualitas ketat di setiap tahap.</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <div style="min-width:44px;height:44px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div>
                        <h6 style="font-weight:700">Pengiriman Aman</h6>
                        <p class="text-muted mb-0" style="font-size:.88rem">Packing khusus untuk memastikan produk sampai dengan selamat.</p>
                    </div>
                </div>
                <a href="{{ route('about') }}" class="btn-primary-custom d-inline-flex mt-3" style="text-decoration:none">Selengkapnya &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONI -->
<section class="section" id="testimoni" style="background:#f1f5f9">
    <div class="container">
        <div class="section-header">
            <h2>Apa Kata Mereka?</h2>
            <p>Testimoni dari pelanggan setia KerajinanKu</p>
            <div class="underline"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimoni-card">
                    <div class="quote">"</div>
                    <p>Kualitas kerajinannya luar biasa! Setiap detail dikerjakan dengan sangat teliti. Pasti akan beli lagi.</p>
                    <div class="author">Rina Wulandari</div>
                    <div class="role">Jakarta Selatan</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimoni-card">
                    <div class="quote">"</div>
                    <p>Pengiriman cepat, packing aman, dan produknya sesuai ekspektasi. Sangat recommend untuk hadiah.</p>
                    <div class="author">Budi Santoso</div>
                    <div class="role">Surabaya</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimoni-card">
                    <div class="quote">"</div>
                    <p>Beli vas bunga untuk dekorasi rumah. Hasilnya cantik banget! Terima kasih KerajinanKu.</p>
                    <div class="author">Maya Putri</div>
                    <div class="role">Bandung</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="section" id="newsletter">
    <div class="container">
        <div style="background:linear-gradient(135deg,#4f46e5,#7c3aed);border-radius:20px;padding:50px 40px;text-align:center">
            <h2 style="color:#fff;font-weight:800;margin-bottom:10px">Dapatkan Info Produk Terbaru</h2>
            <p style="color:rgba(255,255,255,0.8);margin-bottom:24px">Berlangganan newsletter kami untuk mendapatkan update produk dan penawaran spesial.</p>
            <form class="d-flex justify-content-center gap-2 flex-wrap">
                <input type="email" placeholder="Masukkan email anda..." class="form-control" style="max-width:360px;border:none;padding:12px 18px;border-radius:10px;font-size:.9rem">
                <button type="button" class="btn" style="background:#fff;color:#4f46e5;padding:12px 28px;border-radius:10px;font-weight:600">Berlangganan</button>
            </form>
        </div>
    </div>
</section>
@endsection
