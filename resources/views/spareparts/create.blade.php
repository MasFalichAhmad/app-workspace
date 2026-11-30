{{-- resources/views/spareparts/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Sparepart - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Tambah <b>Sparepart</b></h1>
        <a href="{{ route('spareparts.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card">
        <div class="bd">
            <form action="{{ route('spareparts.store') }}" method="POST">
                @csrf
                <div class="grid">
                    <div>
                        <label for="kode_part">Kode Part</label>
                        <input type="text" name="kode_part" id="kode_part" value="{{ old('kode_part') }}" placeholder="Contoh: PRT-005" required>
                        @error('kode_part') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="nama_part">Nama Part</label>
                        <input type="text" name="nama_part" id="nama_part" value="{{ old('nama_part') }}" placeholder="Contoh: LCD iPhone 13" required>
                        @error('nama_part') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="kategori">Kategori</label>
                        <input type="text" name="kategori" id="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Layar / Baterai / Storage" required>
                        @error('kategori') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="harga">Harga (Rp)</label>
                        <input type="number" name="harga" id="harga" min="0" value="{{ old('harga', 0) }}" required>
                        @error('harga') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="stok">Stok Awal</label>
                        <input type="number" name="stok" id="stok" min="0" value="{{ old('stok', 0) }}" required>
                        @error('stok') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="acts" style="margin-top:16px">
                    <button type="submit" class="btn primary">Simpan</button>
                    <a href="{{ route('spareparts.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection