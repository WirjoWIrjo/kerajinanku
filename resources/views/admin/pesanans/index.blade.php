@extends('admin.layout')
@section('title', 'Data Pesanan - Admin')
@section('page-title', 'DATA PESANAN')

@section('content')
<div class="table-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Data Pesanan Kerajinan Tangan</h5>
        <a href="{{ route('admin.pesanans.create') }}" class="btn btn-primary-custom">+ Add Data</a>
    </div>

    <table id="tabelPesanan" class="table table-bordered table-striped" style="width:100%">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>ID Pesanan</th>
                <th>Nama Pelanggan</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total</th>
                <th>Tanggal Pesanan</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pesanans as $i => $pesanan)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $pesanan->id }}</td>
                <td>{{ $pesanan->nama_pelanggan }}</td>
                <td>{{ $pesanan->produk->nama_produk ?? '-' }}</td>
                <td>{{ $pesanan->jumlah }}</td>
                <td>Rp{{ number_format($pesanan->produk->harga ?? 0, 0, ',', '.') }}</td>
                <td style="font-weight:600;color:#4f46e5">Rp{{ number_format($pesanan->total, 0, ',', '.') }}</td>
                <td>{{ $pesanan->tanggal_pesanan->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.pesanans.edit', $pesanan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.pesanans.destroy', $pesanan->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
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
        $('#tabelPesanan').DataTable();
    });
</script>
@endsection
