@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>Data Transaksi</h4>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Tambah Transaksi</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Jenis</th>
                <th>Tanggal</th>
                <th>Total Item</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ ucfirst($t->jenis) }}</td>
                <td>{{ $t->tanggal }}</td>
                <td>{{ $t->barangs->sum('pivot.jumlah') }}</td>
                <td>
                    <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <form class="d-inline" method="POST" action="{{ route('transaksi.destroy',$t->id) }}">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Hapus transaksi?')" class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
