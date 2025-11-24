@extends('layouts.app')

@section('content')
<h3>Tambah Transaksi</h3>

{{-- ALERT ERROR --}}
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Terjadi Kesalahan:</strong>
    <ul class="mb-0">
        @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- ALERT SUCCESS --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('transaksi.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Jenis Transaksi</label>
        <select name="jenis" class="form-control" required>
            <option value="">-- Pilih --</option>
            <option value="masuk" {{ old('jenis') == 'masuk' ? 'selected' : '' }}>Masuk</option>
            <option value="keluar" {{ old('jenis') == 'keluar' ? 'selected' : '' }}>Keluar</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
    </div>

    <hr>

    <h5>Detail Barang</h5>

    <div id="detail-container">
        @if(old('barang_id'))
            {{-- Jika ada error, repopulate field --}}
            @foreach (old('barang_id') as $i => $oldBarang)
                <div class="row mb-2">
                    <div class="col">
                        <select name="barang_id[]" class="form-control">
                            @foreach ($barangs as $b)
                                <option value="{{ $b->id }}" 
                                    {{ $oldBarang == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col">
                        <input type="number" name="jumlah[]" class="form-control" value="{{ old('jumlah')[$i] }}">
                    </div>

                    <div class="col-1">
                        <button type="button" class="btn btn-danger remove-detail">X</button>
                    </div>
                </div>
            @endforeach
        @else
            {{-- Field default --}}
            <div class="row mb-2">
                <div class="col">
                    <select name="barang_id[]" class="form-control">
                        @foreach ($barangs as $b)
                            <option value="{{ $b->id }}">{{ $b->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col">
                    <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah">
                </div>

                <div class="col-1">
                    <button type="button" class="btn btn-danger remove-detail">X</button>
                </div>
            </div>
        @endif
    </div>

    <button type="button" class="btn btn-success mb-3" id="add-detail">Tambah Barang</button>

    <button class="btn btn-primary">Simpan</button>
</form>


<script>
// Tambah field
document.getElementById('add-detail').addEventListener('click', function() {
    let html = `
    <div class="row mb-2">
        <div class="col">
            <select name="barang_id[]" class="form-control">
                @foreach ($barangs as $b)
                    <option value="{{ $b->id }}">{{ $b->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="col">
            <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah">
        </div>

        <div class="col-1">
            <button type="button" class="btn btn-danger remove-detail">X</button>
        </div>
    </div>
    `;
    document.getElementById('detail-container').insertAdjacentHTML('beforeend', html);
});

// Hapus field
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-detail')) {
        e.target.closest('.row').remove();
    }
});
</script>

@endsection
