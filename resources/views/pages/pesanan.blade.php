@extends('layouts.public')
@section('title', 'Buat Pesanan - KerajinanKu')

@section('content')
<section style="background:#f1f5f9;padding:20px 0">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="background:none;padding:0;font-size:.88rem">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:#4f46e5;text-decoration:none">Beranda</a></li>
                <li class="breadcrumb-item active" style="color:#64748b">Buat Pesanan</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:680px">
        <div class="section-header">
            <h2>Buat Pesanan</h2>
            <p>Isi form berikut untuk melakukan pemesanan</p>
            <div class="underline"></div>
        </div>

        @if(session('success'))
            <div class="alert alert-success" style="border-radius:12px">{{ session('success') }}</div>
        @endif

        <div style="background:#fff;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.06);padding:2rem">
            <form action="{{ route('pesanan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label" style="font-weight:600">Nama Lengkap <span style="color:#ef4444">*</span></label>
                    <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror" value="{{ old('nama_pelanggan') }}" placeholder="Masukkan nama lengkap" style="border-radius:10px;padding:12px 16px">
                    @error('nama_pelanggan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-weight:600">Produk <span style="color:#ef4444">*</span></label>
                    <select name="produk_id" class="form-select @error('produk_id') is-invalid @enderror" id="selectProduk" style="border-radius:10px;padding:12px 16px">
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($produks as $produk)
                            <option value="{{ $produk->id }}" data-harga="{{ $produk->harga }}" data-nama="{{ $produk->nama_produk }}" data-stok="{{ $produk->stok }}" {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                                {{ $produk->nama_produk }} — Rp{{ number_format($produk->harga, 0, ',', '.') }} {{ $produk->stok > 0 ? '' : '[HABIS]' }}
                            </option>
                        @endforeach
                    </select>
                    @error('produk_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" style="font-weight:600">Jumlah <span style="color:#ef4444">*</span></label>
                        <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', 1) }}" min="1" id="inputJumlah" style="border-radius:10px;padding:12px 16px">
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small id="stokInfo" style="color:#64748b"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" style="font-weight:600">Tanggal Pesanan <span style="color:#ef4444">*</span></label>
                        <input type="date" name="tanggal_pesanan" class="form-control @error('tanggal_pesanan') is-invalid @enderror" value="{{ old('tanggal_pesanan', date('Y-m-d')) }}" style="border-radius:10px;padding:12px 16px">
                        @error('tanggal_pesanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div id="ringkasan" style="background:#f1f5f9;border-radius:12px;padding:1.25rem;margin-top:8px;display:none">
                    <h6 style="font-weight:700;margin-bottom:12px">Ringkasan Pesanan</h6>
                    <div class="d-flex justify-content-between mb-1">
                        <span style="color:#64748b">Produk</span>
                        <span id="r_produk" style="font-weight:600">—</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span style="color:#64748b">Harga Satuan</span>
                        <span id="r_harga" style="font-weight:600">—</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span style="color:#64748b">Jumlah</span>
                        <span id="r_jumlah" style="font-weight:600">1</span>
                    </div>
                    <div class="d-flex justify-content-between" style="border-top:1px solid #e2e8f0;padding-top:10px;margin-top:8px">
                        <span style="font-weight:700">Total</span>
                        <span id="r_total" style="font-weight:800;color:#4f46e5;font-size:1.15rem">Rp0</span>
                    </div>
                </div>

                <button type="submit" class="btn w-100 mt-3" style="background:#4f46e5;color:#fff;padding:14px;border-radius:10px;font-weight:700;font-size:1rem;border:none">
                    Kirim Pesanan
                </button>
            </form>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
var btnSubmit = document.querySelector('button[type="submit"]');

function hitungTotal() {
    var select = document.getElementById('selectProduk');
    var jumlahInput = document.getElementById('inputJumlah');
    var option = select.options[select.selectedIndex];
    var harga = option.getAttribute('data-harga') || 0;
    var nama = option.getAttribute('data-nama') || '—';
    var stok = parseInt(option.getAttribute('data-stok')) || 0;
    var jumlah = jumlahInput.value || 0;
    var total = harga * jumlah;

    document.getElementById('r_produk').textContent = nama;
    document.getElementById('r_harga').textContent = 'Rp' + Number(harga).toLocaleString('id-ID');
    document.getElementById('r_jumlah').textContent = jumlah;
    document.getElementById('r_total').textContent = 'Rp' + total.toLocaleString('id-ID');
    document.getElementById('ringkasan').style.display = select.value ? 'block' : 'none';

    // Stok handling
    var stokInfo = document.getElementById('stokInfo');
    if (select.value) {
        jumlahInput.max = stok;
        if (stok <= 0) {
            stokInfo.textContent = 'Stok habis, tidak dapat dipesan';
            stokInfo.style.color = '#ef4444';
            btnSubmit.disabled = true;
            btnSubmit.style.background = '#94a3b8';
        } else if (jumlah > stok) {
            stokInfo.textContent = 'Melebihi stok tersedia (maks ' + stok + ')';
            stokInfo.style.color = '#ef4444';
            btnSubmit.disabled = true;
            btnSubmit.style.background = '#94a3b8';
        } else {
            stokInfo.textContent = 'Sisa stok: ' + stok;
            stokInfo.style.color = '#16a34a';
            btnSubmit.disabled = false;
            btnSubmit.style.background = '#4f46e5';
        }
    } else {
        stokInfo.textContent = '';
        btnSubmit.disabled = false;
        btnSubmit.style.background = '#4f46e5';
    }
}

document.getElementById('selectProduk').addEventListener('change', hitungTotal);
document.getElementById('inputJumlah').addEventListener('input', hitungTotal);

// Pre-select product from query string
var params = new URLSearchParams(window.location.search);
var preselect = params.get('produk');
if (preselect) {
    document.getElementById('selectProduk').value = preselect;
}
hitungTotal();
</script>
@endsection
