{{-- resources/views/service-types/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Layanan - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Edit <b>{{ $serviceType->nama_layanan }}</b></h1>
        <a href="{{ route('service-types.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card">
        <div class="bd">
            <form action="{{ route('service-types.update', $serviceType->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid">
                    <div>
                        <label for="nama_layanan">Nama Layanan</label>
                        <input type="text" name="nama_layanan" id="nama_layanan" value="{{ old('nama_layanan', $serviceType->nama_layanan) }}" required>
                        @error('nama_layanan') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="biaya_jasa">Biaya Jasa (Rp)</label>
                        <input type="number" name="biaya_jasa" id="biaya_jasa" min="0" value="{{ old('biaya_jasa', $serviceType->biaya_jasa) }}" required>
                        @error('biaya_jasa') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="estimasi_hari">Estimasi Pengerjaan (Hari)</label>
                        <input type="number" name="estimasi_hari" id="estimasi_hari" min="1" value="{{ old('estimasi_hari', $serviceType->estimasi_hari) }}" required>
                        @error('estimasi_hari') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="deskripsi">Deskripsi (Opsional)</label>
                        <input type="text" name="deskripsi" id="deskripsi" value="{{ old('deskripsi', $serviceType->deskripsi) }}">
                        @error('deskripsi') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="acts" style="margin-top:16px">
                    <button type="submit" class="btn primary">Simpan Perubahan</button>
                    <a href="{{ route('service-types.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection