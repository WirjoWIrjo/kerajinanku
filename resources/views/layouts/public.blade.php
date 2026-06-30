<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KerajinanKu')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',sans-serif}
        body{background:#f8fafc;color:#1e293b}
        a{text-decoration:none}

        /* NAVBAR */
        .navbar-main{background:rgba(255,255,255,0.92);backdrop-filter:blur(12px);border-bottom:1px solid #e2e8f0;padding:12px 0;position:sticky;top:0;z-index:1000}
        .navbar-main .brand{font-weight:800;font-size:1.2rem;color:#4f46e5}
        .navbar-main .brand span{font-weight:400;color:#64748b;font-size:.75rem;display:block}
        .navbar-main .nav-link{font-weight:500;color:#475569;padding:8px 16px;font-size:.9rem;border-radius:8px;transition:all .2s}
        .navbar-main .nav-link:hover,.navbar-main .nav-link.active{color:#4f46e5;background:#eef2ff}
        .navbar-main .btn-login{background:#4f46e5;color:#fff;padding:8px 20px;border-radius:8px;font-weight:600;font-size:.85rem;border:none;text-decoration:none;display:inline-block}
        .navbar-main .btn-login:hover{background:#4338ca;color:#fff}
        .navbar-main .btn-dashboard{background:#eef2ff;color:#4f46e5;padding:8px 16px;border-radius:8px;font-weight:600;font-size:.85rem;border:none;text-decoration:none;display:inline-block}
        .navbar-main .btn-dashboard:hover{background:#e0e7ff;color:#4338ca}
        .navbar-main .btn-logout{background:transparent;color:#ef4444;padding:8px 16px;border-radius:8px;font-weight:600;font-size:.85rem;border:1px solid #fecaca;text-decoration:none;display:inline-block}
        .navbar-main .btn-logout:hover{background:#fef2f2;color:#dc2626}
        .navbar-main .user-badge{display:flex;align-items:center;gap:8px;background:#f1f5f9;padding:6px 14px 6px 8px;border-radius:8px}
        .navbar-main .user-avatar{width:32px;height:32px;background:#4f46e5;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem}

        /* HERO */
        .hero{position:relative;background:linear-gradient(135deg,#eef2ff 0%,#e0e7ff 40%,#c7d2fe 70%,#a5b4fc 100%);padding:100px 0 120px;overflow:hidden}
        .hero::after{content:'';position:absolute;bottom:-2px;left:0;width:100%;height:80px;background:#f8fafc;border-radius:50% 50% 0 0/100% 100% 0 0}
        .hero .title{font-size:3.2rem;font-weight:800;color:#1e293b;line-height:1.15}
        .hero .subtitle{font-size:1.15rem;color:#6366f1;font-weight:500;margin:12px 0 20px}
        .hero .desc{color:#64748b;font-size:1rem;line-height:1.7;max-width:500px}
        .hero .btn-primary-custom{background:#4f46e5;color:#fff;padding:14px 36px;border-radius:10px;font-weight:600;border:none;font-size:1rem;display:inline-flex;align-items:center;gap:8px;transition:all .2s}
        .hero .btn-primary-custom:hover{background:#4338ca;color:#fff;transform:translateY(-2px);box-shadow:0 8px 25px rgba(79,70,229,0.3)}
        .hero .btn-outline-custom{background:transparent;color:#4f46e5;padding:14px 36px;border-radius:10px;font-weight:600;border:2px solid #4f46e5;font-size:1rem;display:inline-flex;align-items:center;gap:8px;transition:all .2s}
        .hero .btn-outline-custom:hover{background:#4f46e5;color:#fff}
        .hero-photo{width:260px;height:260px;border-radius:50%;object-fit:cover;border:6px solid rgba(255,255,255,0.5);box-shadow:0 12px 40px rgba(79,70,229,0.25)}

        /* SECTIONS */
        .section{padding:70px 0}
        .section-header{text-align:center;margin-bottom:50px}
        .section-header h2{font-size:2rem;font-weight:800;color:#1e293b}
        .section-header p{color:#64748b;font-size:1rem;margin-top:10px}
        .section-header .underline{width:60px;height:4px;background:linear-gradient(90deg,#4f46e5,#818cf8);border-radius:2px;margin:12px auto 0}

        /* CARDS */
        .card-produk{border:none;border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 4px 20px rgba(0,0,0,0.06);transition:all .3s}
        .card-produk:hover{transform:translateY(-6px);box-shadow:0 12px 40px rgba(0,0,0,0.1)}
        .card-produk img{height:220px;object-fit:cover}
        .card-produk .card-body{padding:1.25rem}
        .card-produk .card-title{font-weight:700;font-size:1.05rem;color:#1e293b}
        .card-produk .harga{color:#4f46e5;font-weight:700;font-size:1.15rem}
        .card-produk .badge-bahan{background:#eef2ff;color:#4f46e5;font-size:.72rem;padding:4px 12px;border-radius:20px;font-weight:500}
        .card-produk .btn-detail{background:#4f46e5;color:#fff;border:none;padding:6px 16px;border-radius:8px;font-size:.8rem;font-weight:500}
        .card-produk .btn-detail:hover{background:#4338ca;color:#fff}

        /* STAT */
        .stat-box{text-align:center;padding:30px 20px;background:#fff;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.06)}
        .stat-box .number{font-size:2.5rem;font-weight:800;color:#4f46e5}
        .stat-box .label{color:#64748b;font-size:.9rem;margin-top:4px}

        /* TESTIMONI */
        .testimoni-card{background:#fff;border-radius:16px;padding:30px;box-shadow:0 4px 20px rgba(0,0,0,0.06);position:relative}
        .testimoni-card .quote{font-size:2rem;color:#c7d2fe;position:absolute;top:16px;right:24px}
        .testimoni-card p{color:#475569;font-style:italic;line-height:1.7;margin-bottom:16px}
        .testimoni-card .author{font-weight:700;color:#1e293b;font-size:.9rem}
        .testimoni-card .role{color:#64748b;font-size:.8rem}

        /* FOOTER */
        .footer{background:#0f172a;color:#94a3b8;padding:50px 0 25px;margin-top:0}
        .footer h5{color:#fff;font-weight:700;margin-bottom:16px;font-size:1rem}
        .footer a{color:#94a3b8;font-size:.88rem;transition:color .2s;display:block;padding:3px 0}
        .footer a:hover{color:#818cf8}
        .footer .brand-footer{font-size:1.3rem;font-weight:800;color:#818cf8;margin-bottom:10px}
        .footer .copyright{border-top:1px solid #1e293b;padding-top:20px;margin-top:30px;text-align:center;font-size:.82rem;color:#64748b}
    </style>
    @yield('styles')
</head>
<body>

<nav class="navbar-main">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('home') }}" class="brand">KerajinanKu<span>Handmade with Love</span></a>
        <div class="d-flex align-items-center gap-1" id="mainNav">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('pesanan.create') }}" class="nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">Pesan</a>
            <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
            <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>

            @auth
                <div class="user-badge ms-2">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->username, 0, 1)) }}</div>
                    <span style="font-weight:600;font-size:.88rem;color:#334155">{{ auth()->user()->username }}</span>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn-dashboard ms-1">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn-logout ms-1">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-login ms-2">Login</a>
            @endauth
        </div>
    </div>
</nav>

@yield('content')

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="brand-footer">KerajinanKu</div>
                <p style="font-size:.88rem;line-height:1.7">Platform marketplace kerajinan tangan autentik dari pengrajin lokal Indonesia. Mendukung UMKM dan melestarikan budaya seni kerajinan nusantara.</p>
            </div>
            <div class="col-md-2 mb-4">
                <h5>Navigasi</h5>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('pesanan.create') }}">Buat Pesanan</a>
                <a href="{{ route('about') }}">Tentang</a>
                <a href="{{ route('contact') }}">Kontak</a>
            </div>            <div class="col-md-3 mb-4">
                <h5>Produk</h5>
                <a href="{{ route('home') }}#produk">Semua Produk</a>
                <a href="{{ route('home') }}#statistik">Statistik</a>
                <a href="{{ route('home') }}#testimoni">Testimoni</a>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Kontak</h5>
                <a href="mailto:ajost.scada@gmail.com">ajost.scada@gmail.com</a>
                <a href="tel:+6281234567890">+62 815-9653-601</a>
                <a href="#">Jl. Bojonggede OD-16, Bogor</a>
            </div>
        </div>
        <div class="copyright">
            &copy; 2026 KerajinanKu. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
