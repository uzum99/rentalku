@extends('layouts.app')
@section('title', 'Data Barang')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Barang</h3>
    <a href="{{ route('barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
</div>
<div class="card p-3 table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Foto</th><th>Nama Barang</th><th>Tarif/Hari</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($barangs as $barang)
    <tr>
        <td>
            @if($barang->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($barang->foto))
                <img src="{{ asset('storage/'.$barang->foto) }}" width="65" height="50" style="object-fit:cover">
            @elseif($barang->foto && file_exists(public_path('images/barang/'.$barang->foto)))
                <img src="{{ asset('images/barang/'.$barang->foto) }}" width="65" height="50" style="object-fit:cover">
            @else - @endif
        </td>
        <td>{{ $barang->nama_barang }}</td>
        <td>Rp {{ number_format($barang->tarif,0,',','.') }}</td>
        <td>{{ $barang->stok }}</td>
        <td class="text-nowrap">
            <a href="{{ route('barang.edit',$barang) }}" class="btn btn-warning btn-sm">Edit</a>
            <form class="d-inline" method="POST" action="{{ route('barang.destroy',$barang) }}" onsubmit="return confirm('Hapus barang ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @empty <tr><td colspan="5" class="text-center">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
