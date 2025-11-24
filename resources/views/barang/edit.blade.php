@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Edit Barang</h4>

    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" value="{{ $barang->nama }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control">
                @foreach($kategoris as $k)
                <option value="{{ $k->id }}" @selected($k->id == $barang->kategori_id)>
                    {{ $k->nama }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" value="{{ $barang->stok }}" class="form-control" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
