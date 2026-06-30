@extends('admin.layout')
@section('title', 'Edit Pesanan - Admin')
@section('page-title', 'EDIT PESANAN')

@section('content')
<div class="table-container">
    <h5 class="mb-4">Form Edit Pesanan</h5>

    <form action="{{ route('admin.pesanans.update', $pesanan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror" value="{{ old('nama_pelanggan', $pesanan->nama_pelanggan) }}" placeholder="Masukkan nama pelanggan">
                @error('nama_pelanggan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Produk <span class="text-danger">*</span></label>
                <select name="produk_id" class="form-select @error('produk_id') is-invalid @enderror" id="selectProduk">
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($produks as $produk)
                        <option value="{{ $produk->id }}" data-harga="{{ $produk->harga }}" data-stok="{{ $produk->stok }}" {{ old('produk_id', $pesanan->produk_id) == $produk->id ? 'selected' : '' }}>
                            {{ $produk->nama_produk }} - Rp{{ number_format($produk->harga, 0, ',', '.') }} {{ $produk->stok > 0 ? '' : '[HABIS]' }}
                        </option>
                    @endforeach
                </select>
                @error('produk_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $pesanan->jumlah) }}" min="1" id="inputJumlah">
                @error('jumlah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small id="stokInfo" class="text-muted"></small>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Pesanan <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_pesanan" class="form-control @error('tanggal_pesanan') is-invalid @enderror" value="{{ old('tanggal_pesanan', $pesanan->tanggal_pesanan->format('Y-m-d')) }}">
                @error('tanggal_pesanan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="mb-3 p-3" style="background:#f1f5f9;border-radius:10px">
            <strong>Estimasi Total: </strong>
            <span id="estimasiTotal" style="color:#4f46e5;font-weight:700;font-size:1.1rem">Rp0</span>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">Update</button>
            <a href="{{ route('admin.pesanans.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
var btnSubmit = document.querySelector('button[type="submit"]');

function hitungTotal() {
    var select = document.getElementById('selectProduk');
    var jumlahInput = document.getElementById('inputJumlah');
    var option = select.options[select.selectedIndex];
    var harga = option.getAttribute('data-harga') || 0;
    var stok = parseInt(option.getAttribute('data-stok')) || 0;
    var jumlah = jumlahInput.value || 0;
    var total = harga * jumlah;
    document.getElementById('estimasiTotal').textContent = 'Rp' + total.toLocaleString('id-ID');

    var stokInfo = document.getElementById('stokInfo');
    if (select.value) {
        jumlahInput.max = stok;
        if (stok <= 0) {
            stokInfo.textContent = 'Stok habis, tidak dapat dipesan';
            stokInfo.style.color = '#ef4444';
            btnSubmit.disabled = true;
        } else if (jumlah > stok) {
            stokInfo.textContent = 'Melebihi stok tersedia (maks ' + stok + ')';
            stokInfo.style.color = '#ef4444';
            btnSubmit.disabled = true;
        } else {
            stokInfo.textContent = 'Sisa stok: ' + stok;
            stokInfo.style.color = '#16a34a';
            btnSubmit.disabled = false;
        }
    } else {
        stokInfo.textContent = '';
        btnSubmit.disabled = false;
    }
}

document.getElementById('selectProduk').addEventListener('change', hitungTotal);
document.getElementById('inputJumlah').addEventListener('input', hitungTotal);
hitungTotal();
</script>
@endsection
