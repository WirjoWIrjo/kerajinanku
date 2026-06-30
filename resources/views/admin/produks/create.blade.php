@extends('admin.layout')
@section('title', 'Tambah Produk - Admin')
@section('page-title', 'TAMBAH PRODUK')

@section('content')
<div class="table-container">
    <h5 class="mb-4">Form Tambah Produk</h5>

    <form action="{{ route('admin.produks.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Gambar Produk <span class="text-danger">*</span></label>
                <input type="file" name="gambar" id="inputGambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*" required>
                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Format: JPG, JPEG, PNG, WebP. Maks 2MB.</small>
                <div class="mt-2">
                    <img id="previewGambar" src="#" alt="Preview" style="max-width:200px;max-height:200px;border-radius:8px;display:none;border:1px solid #e2e8f0">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk') }}" placeholder="Masukkan nama produk">
                    @error('nama_produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Bahan <span class="text-danger">*</span></label>
                    <input type="text" name="bahan" class="form-control @error('bahan') is-invalid @enderror" value="{{ old('bahan') }}" placeholder="Masukkan bahan">
                    @error('bahan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga <span class="text-danger">*</span></label>
                    <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}" placeholder="Masukkan harga" min="0">
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Pengrajin <span class="text-danger">*</span></label>
                    <input type="text" name="pengrajin" class="form-control @error('pengrajin') is-invalid @enderror" value="{{ old('pengrajin') }}" placeholder="Masukkan nama pengrajin">
                    @error('pengrajin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', 0) }}" placeholder="Masukkan jumlah stok" min="0">
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">Simpan</button>
            <a href="{{ route('admin.produks.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('inputGambar').addEventListener('change', function(e) {
    const preview = document.getElementById('previewGambar');
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            preview.src = ev.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});
</script>
@endsection
