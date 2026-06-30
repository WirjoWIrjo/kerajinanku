@extends('layouts.public')
@section('title', 'Tentang Kami - KerajinanKu')

@section('content')
<!-- PAGE HEADER -->
<section style="background:linear-gradient(135deg,#eef2ff 0%,#e0e7ff 100%);padding:80px 0 60px;text-align:center">
    <div class="container">
        <h1 style="font-weight:800;font-size:2.4rem;color:#1e293b">Tentang Kami</h1>
        <p style="color:#6366f1;font-size:1.05rem;margin-top:8px">Mengenal lebih dekat KerajinanKu</p>
        <div style="width:60px;height:4px;background:linear-gradient(90deg,#4f46e5,#818cf8);border-radius:2px;margin:14px auto 0"></div>
    </div>
</section>

<!-- Misi -->
<section class="section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=600&h=400&fit=crop" alt="Misi Kami" style="width:100%;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,0.1)">
            </div>
            <div class="col-lg-6">
                <h2 style="font-weight:800;font-size:1.8rem">Misi Kami</h2>
                <div class="underline mb-4" style="margin-left:0"></div>
                <p style="color:#475569;line-height:1.8;margin-bottom:16px">KerajinanKu hadir sebagai jembatan antara pengrajin lokal Indonesia dengan masyarakat luas yang menghargai keindahan dan keunikan karya tangan.</p>
                <p style="color:#475569;line-height:1.8;margin-bottom:16px">Kami berkomitmen untuk mendukung UMKM dan melestarikan warisan budaya seni kerajinan nusantara agar terus lestari dan dikenal oleh generasi masa kini.</p>
                <p style="color:#475569;line-height:1.8">Setiap produk yang kami tampilkan telah melalui proses kurasi ketat untuk memastikan kualitas, keunikan, dan keaslian dari setiap karya.</p>
            </div>
        </div>
    </div>
</section>

<!-- TIMELINE -->
<section class="section" style="background:#f1f5f9">
    <div class="container">
        <div class="section-header">
            <h2>Perjalanan Kami</h2>
            <p>Tonggak penting dalam sejarah KerajinanKu</p>
            <div class="underline"></div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div style="background:#fff;border-radius:16px;padding:30px;box-shadow:0 4px 20px rgba(0,0,0,0.06);text-align:center">
                    <div style="width:60px;height:60px;background:#eef2ff;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                        <span style="font-weight:800;color:#4f46e5;font-size:1.3rem">2022</span>
                    </div>
                    <h6 style="font-weight:700">Pendirian</h6>
                    <p style="color:#64748b;font-size:.88rem">KerajinanKu didirikan dengan visi mendukung pengrajin lokal Indonesia.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div style="background:#fff;border-radius:16px;padding:30px;box-shadow:0 4px 20px rgba(0,0,0,0.06);text-align:center">
                    <div style="width:60px;height:60px;background:#fef3c7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                        <span style="font-weight:800;color:#d97706;font-size:1.3rem">2024</span>
                    </div>
                    <h6 style="font-weight:700">Ekspansi Nasional</h6>
                    <p style="color:#64748b;font-size:.88rem">Menjangkau 30+ kota di seluruh Indonesia dengan 50+ pengrajin mitra.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div style="background:#fff;border-radius:16px;padding:30px;box-shadow:0 4px 20px rgba(0,0,0,0.06);text-align:center">
                    <div style="width:60px;height:60px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                        <span style="font-weight:800;color:#16a34a;font-size:1.3rem">2026</span>
                    </div>
                    <h6 style="font-weight:700">Go Digital</h6>
                    <p style="color:#64748b;font-size:.88rem">Platform digital untuk memudahkan pelanggan menemukan kerajinan favorit.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TIM -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Tim Kami</h2>
            <p>Orang-orang di balik KerajinanKu</p>
            <div class="underline"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-3 col-6 mb-4 text-center">
                <img src="{{ asset('storage/avatars/wirjo.jpg') }}" alt="Wirjo Wirjo" style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin-bottom:12px;box-shadow:0 4px 16px rgba(0,0,0,0.1)">
                <h6 style="font-weight:700;margin-bottom:2px">Wirjo Wirjo</h6>
                <p style="color:#64748b;font-size:.82rem">Founder & CEO</p>
            </div>
            <div class="col-md-3 col-6 mb-4 text-center">
                <img src="{{ asset('storage/avatars/Elon.jpg') }}" alt="Elon Musk" style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin-bottom:12px;box-shadow:0 4px 16px rgba(0,0,0,0.1)">
                <h6 style="font-weight:700;margin-bottom:2px">Elon Musk</h6>
                <p style="color:#64748b;font-size:.82rem">Tech Advisor</p>
            </div>
            <div class="col-md-3 col-6 mb-4 text-center">
                <img src="{{ asset('storage/avatars/Bill.jpg') }}" alt="Bill Gates" style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin-bottom:12px;box-shadow:0 4px 16px rgba(0,0,0,0.1)">
                <h6 style="font-weight:700;margin-bottom:2px">Bill Gates</h6>
                <p style="color:#64748b;font-size:.82rem">Design Visionary</p>
            </div>
            <div class="col-md-3 col-6 mb-4 text-center">
                <img src="{{ asset('storage/avatars/Oprah.jpg') }}" alt="Oprah Winfrey" style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin-bottom:12px;box-shadow:0 4px 16px rgba(0,0,0,0.1)">
                <h6 style="font-weight:700;margin-bottom:2px">Oprah Winfrey</h6>
                <p style="color:#64748b;font-size:.82rem">Brand Ambassador</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section" style="background:linear-gradient(135deg,#eef2ff 0%,#e0e7ff 100%)">
    <div class="container text-center">
        <h2 style="font-weight:800;font-size:1.8rem">Tertarik dengan Kerajinan Kami?</h2>
        <p style="color:#64748b;margin:12px 0 24px">Jelajahi koleksi lengkap kami sekarang juga.</p>
        <a href="{{ route('home') }}#produk" style="background:#4f46e5;color:#fff;padding:14px 36px;border-radius:10px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:all .2s" onmouseover="this.style.background='#4338ca'" onmouseout="this.style.background='#4f46e5'">Lihat Koleksi &rarr;</a>
    </div>
</section>
@endsection
