@extends('admin.layout')
@section('title', 'Dashboard - Admin')
@section('page-title', 'DASHBOARD')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="stat-number">{{ $totalProduk }}</div>
                <div class="stat-label">Total Produk</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="stat-number">{{ \App\Models\Produk::sum('stok') }}</div>
                <div class="stat-label">Total Stok</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="stat-number">{{ \App\Models\Pesanan::count() }}</div>
                <div class="stat-label">Total Pesanan</div>
            </div>
        </div>
    </div>
</div>

<div class="table-container mt-4">
    <h5 class="mb-3">Data Produk Kerajinan Tangan</h5>
    <div class="d-flex gap-2 mb-3">
        <a href="{{ route('admin.produks.create') }}" class="btn btn-primary-custom">
            + Add Data
        </a>
        <a href="{{ route('admin.produks.export-pdf') }}" class="btn btn-danger">
            PDF
        </a>
    </div>
    <table id="tabelProduk" class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>ID Produk</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Bahan</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Pengrajin</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produks as $i => $produk)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $produk->id }}</td>
                <td><img src="{{ Storage::url($produk->gambar) }}" alt="{{ $produk->nama_produk }}" width="80" height="60" style="object-fit:cover;border-radius:6px;"></td>
                <td>{{ $produk->nama_produk }}</td>
                <td>{{ $produk->bahan }}</td>
                <td>Rp{{ number_format($produk->harga, 0, ',', '.') }}</td>
                <td>
                    @if($produk->stok > 0)
                        <span style="color:#16a34a;font-weight:600">{{ $produk->stok }}</span>
                    @else
                        <span style="color:#ef4444;font-weight:600">Habis</span>
                    @endif
                </td>
                <td>{{ $produk->pengrajin }}</td>
                <td>
                    <a href="{{ route('admin.produks.edit', $produk->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.produks.destroy', $produk->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#tabelProduk').DataTable();
    });
</script>
@endsection
