@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Detail Barang</h4>

    <div class="card">
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $barang->nama }}</p>
            <p><strong>Kategori:</strong> {{ $barang->kategori->nama }}</p>
            <p><strong>Stok:</strong> {{ $barang->stok }}</p>
        </div>
    </div>

    <a href="{{ route('barang.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
