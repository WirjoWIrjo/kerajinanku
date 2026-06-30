@extends('layouts.public')
@section('title', 'Kontak - KerajinanKu')

@section('content')
<!-- PAGE HEADER -->
<section style="background:linear-gradient(135deg,#eef2ff 0%,#e0e7ff 100%);padding:80px 0 60px;text-align:center">
    <div class="container">
        <h1 style="font-weight:800;font-size:2.4rem;color:#1e293b">Hubungi Kami</h1>
        <p style="color:#6366f1;font-size:1.05rem;margin-top:8px">Kami siap membantu anda</p>
        <div style="width:60px;height:4px;background:linear-gradient(90deg,#4f46e5,#818cf8);border-radius:2px;margin:14px auto 0"></div>
    </div>
</section>

<!-- KONTEN -->
<section class="section">
    <div class="container">
        <div class="row g-4">
            <!-- INFO KONTAK -->
            <div class="col-lg-5">
                <h3 style="font-weight:700;font-size:1.4rem;margin-bottom:20px">Informasi Kontak</h3>
                <div class="d-flex gap-3 mb-4">
                    <div style="min-width:48px;height:48px;background:#eef2ff;border-radius:12px;display:flex;align-items:center;justify-content:center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#4f46e5" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h6 style="font-weight:700;margin-bottom:2px">Alamat</h6>
                        <p style="color:#64748b;font-size:.88rem;margin:0">Jl. Bojonggede <OD-16></OD-16><br>Bogor, 12345</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-4">
                    <div style="min-width:48px;height:48px;background:#fef3c7;border-radius:12px;display:flex;align-items:center;justify-content:center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h6 style="font-weight:700;margin-bottom:2px">Email</h6>
                        <p style="color:#64748b;font-size:.88rem;margin:0">ajost.scada@gmail.com<br>support.ajost@gmail.com</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-4">
                    <div style="min-width:48px;height:48px;background:#dcfce7;border-radius:12px;display:flex;align-items:center;justify-content:center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h6 style="font-weight:700;margin-bottom:2px">Telepon</h6>
                        <p style="color:#64748b;font-size:.88rem;margin:0">+62 815-39653-601<br>Senin - Sabtu, 08.00 - 17.00</p>
                    </div>
                </div>

                <div style="background:#f1f5f9;border-radius:16px;padding:24px;margin-top:24px">
                    <h6 style="font-weight:700;margin-bottom:12px">Jam Operasional</h6>
                    <div class="d-flex justify-content-between" style="font-size:.88rem">
                        <span style="color:#64748b">Senin - Jumat</span>
                        <span style="font-weight:600">08:00 - 17:00</span>
                    </div>
                    <div class="d-flex justify-content-between mt-1" style="font-size:.88rem">
                        <span style="color:#64748b">Sabtu</span>
                        <span style="font-weight:600">09:00 - 14:00</span>
                    </div>
                    <div class="d-flex justify-content-between mt-1" style="font-size:.88rem">
                        <span style="color:#64748b">Minggu</span>
                        <span style="font-weight:600;color:#ef4444">Libur</span>
                    </div>
                </div>
            </div>

            <!-- FORM KONTAK -->
            <div class="col-lg-7">
                <div style="background:#fff;border-radius:16px;padding:36px;box-shadow:0 4px 20px rgba(0,0,0,0.06)">
                    <h3 style="font-weight:700;font-size:1.4rem;margin-bottom:20px">Kirim Pesan</h3>

                    @if(session('success'))
                        <div class="alert alert-success" style="border-radius:10px;font-size:.9rem">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight:500;font-size:.88rem">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Masukkan nama" style="border-radius:10px;padding:11px 14px;border:1px solid #e2e8f0">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight:500;font-size:.88rem">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Masukkan email" style="border-radius:10px;padding:11px 14px;border:1px solid #e2e8f0">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" style="font-weight:500;font-size:.88rem">Subjek</label>
                            <input type="text" name="subjek" class="form-control" value="{{ old('subjek') }}" placeholder="Perihal pesan anda" style="border-radius:10px;padding:11px 14px;border:1px solid #e2e8f0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" style="font-weight:500;font-size:.88rem">Pesan</label>
                            <textarea name="pesan" class="form-control @error('pesan') is-invalid @enderror" rows="5" placeholder="Tulis pesan anda..." style="border-radius:10px;padding:11px 14px;border:1px solid #e2e8f0">{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" style="background:#4f46e5;color:#fff;padding:12px 32px;border-radius:10px;font-weight:600;border:none;font-size:.95rem;transition:all .2s" onmouseover="this.style.background='#4338ca'" onmouseout="this.style.background='#4f46e5'">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MAP PLACEHOLDER -->
<section style="padding:0 0 0">
    <div style="background:#e2e8f0;height:300px;display:flex;align-items:center;justify-content:center;border-radius:0">
        <div class="text-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="#94a3b8" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <p style="color:#64748b;margin-top:8px">Jl. Bojonggede OD-16, Bogor</p>
        </div>
    </div>
</section>
@endsection
