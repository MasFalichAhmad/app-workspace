{{-- resources/views/service-types/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Layanan - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Tambah <b>Layanan</b></h1>
        <a href="{{ route('service-types.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card">
        <div class="bd">
            <form action="{{ route('service-types.store') }}" method="POST">
                @csrf
                <div class="grid">
                    <div>
                        <label for="nama_layanan">Nama Layanan</label>
                        <input type="text" name="nama_layanan" id="nama_layanan" value="{{ old('nama_layanan') }}" placeholder="Contoh: Ganti LCD / Layar" required>
                        @error('nama_layanan') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="biaya_jasa">Biaya Jasa (Rp)</label>
                        <input type="number" name="biaya_jasa" id="biaya_jasa" min="0" value="{{ old('biaya_jasa', 0) }}" required>
                        @error('biaya_jasa') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="estimasi_hari">Estimasi Pengerjaan (Hari)</label>
                        <input type="number" name="estimasi_hari" id="estimasi_hari" min="1" value="{{ old('estimasi_hari', 1) }}" required>
                        @error('estimasi_hari') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="deskripsi">Deskripsi (Opsional)</label>
                        <input type="text" name="deskripsi" id="deskripsi" value="{{ old('deskripsi') }}" placeholder="Keterangan singkat layanan">
                        @error('deskripsi') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="acts" style="margin-top:16px">
                    <button type="submit" class="btn primary">Simpan</button>
                    <a href="{{ route('service-types.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection