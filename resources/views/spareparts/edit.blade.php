{{-- resources/views/spareparts/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Sparepart - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Edit <b>{{ $sparepart->nama_part }}</b></h1>
        <a href="{{ route('spareparts.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card">
        <div class="bd">
            <form action="{{ route('spareparts.update', $sparepart->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid">
                    <div>
                        <label for="kode_part">Kode Part</label>
                        <input type="text" name="kode_part" id="kode_part" value="{{ old('kode_part', $sparepart->kode_part) }}" required>
                    </div>
                    <div>
                        <label for="nama_part">Nama Part</label>
                        <input type="text" name="nama_part" id="nama_part" value="{{ old('nama_part', $sparepart->nama_part) }}" required>
                    </div>
                    <div>
                        <label for="kategori">Kategori</label>
                        <input type="text" name="kategori" id="kategori" value="{{ old('kategori', $sparepart->kategori) }}" required>
                    </div>
                    <div>
                        <label for="harga">Harga (Rp)</label>
                        <input type="number" name="harga" id="harga" min="0" value="{{ old('harga', $sparepart->harga) }}" required>
                    </div>
                    <div>
                        <label for="stok">Stok</label>
                        <input type="number" name="stok" id="stok" min="0" value="{{ old('stok', $sparepart->stok) }}" required>
                    </div>
                </div>
                <div class="acts" style="margin-top:16px">
                    <button type="submit" class="btn primary">Simpan Perubahan</button>
                    <a href="{{ route('spareparts.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection