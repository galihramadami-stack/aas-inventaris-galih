@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Detail Kategori</h4>

    <div class="card">
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $kategori->nama }}</p>
        </div>
    </div>

    <a href="{{ route('kategori.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
