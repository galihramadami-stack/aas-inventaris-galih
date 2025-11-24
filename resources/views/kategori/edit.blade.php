@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Edit Kategori</h4>

    <form method="POST" action="{{ route('kategori.update', $kategori->id) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" class="form-control" name="nama" value="{{ $kategori->nama }}" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
