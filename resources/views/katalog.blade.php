@extends('layouts.app')
@section('title', 'Katalog RentalKu')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div><h2 class="mb-1">Katalog Barang</h2><p class="text-secondary mb-0">Pilih barang yang ingin disewa.</p></div>
    <form class="d-flex gap-2" method="GET">
        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari barang...">
        <button class="btn btn-primary">Cari</button>
    </form>
</div>
<div class="row g-4">
    @forelse($barangs as $barang)
    <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="card h-100 overflow-hidden">
            @if($barang->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($barang->foto))
                <img class="card-img-top product-img" src="{{ asset('storage/'.$barang->foto) }}" alt="{{ $barang->nama_barang }}">
            @elseif($barang->foto && file_exists(public_path('images/barang/'.$barang->foto)))
                <img class="card-img-top product-img" src="{{ asset('images/barang/'.$barang->foto) }}" alt="{{ $barang->nama_barang }}">
            @else
                <div class="product-img d-flex align-items-center justify-content-center text-secondary">Foto Barang</div>
            @endif
            <div class="card-body">
                <h5>{{ $barang->nama_barang }}</h5>
                <p class="text-secondary small">{{ $barang->deskripsi }}</p>
                <div class="fw-bold text-primary">Rp {{ number_format($barang->tarif,0,',','.') }} / hari</div>
                <span class="badge {{ $barang->stok > 0 ? 'bg-success' : 'bg-danger' }} mt-2">
                    Stok: {{ $barang->stok }}
                </span>
            </div>
        </div>
    </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Barang tidak ditemukan.</div></div>
    @endforelse
</div>
@endsection
