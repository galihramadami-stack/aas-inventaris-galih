@extends('layouts.app')

@section('content')
<h3>Detail Transaksi</h3>

<div class="card">
    <div class="card-body">

        <table class="table">
            <tr>
                <th>Tanggal</th>
                <td>{{ $transaksi->tanggal }}</td>
            </tr>
            <tr>
                <th>Jenis</th>
                <td><span class="badge bg-primary">{{ ucfirst($transaksi->jenis) }}</span></td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <td>{{ $transaksi->keterangan }}</td>
            </tr>
        </table>

        <h5 class="mt-4">Daftar Barang</h5>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi->barangs as $b)
                    <tr>
                        <td>{{ $b->nama }}</td>
                        <td>{{ $b->pivot->jumlah }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mt-3">Kembali</a>

    </div>
</div>
@endsection
