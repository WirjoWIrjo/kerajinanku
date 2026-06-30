@extends('admin.layout')
@section('title', 'Data Produk - Admin')
@section('page-title', 'DATA PRODUK')

@section('content')
<div class="table-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Data Produk Kerajinan Tangan</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.produks.create') }}" class="btn btn-primary-custom">+ Add Data</a>
            <a href="{{ route('admin.produks.export-pdf') }}" class="btn btn-danger">PDF</a>
        </div>
    </div>

    <table id="tabelProduk" class="table table-bordered table-striped" style="width:100%">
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
