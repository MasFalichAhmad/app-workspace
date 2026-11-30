{{-- resources/views/customers/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Pelanggan - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Tambah <b>Pelanggan</b></h1>
        <a href="{{ route('customers.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card">
        <div class="bd">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                <div class="grid">
                    <div>
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama') }}" placeholder="Contoh: Rudi Hartono" required>
                        @error('nama') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="no_hp">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" required>
                        @error('no_hp') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="email">Email (Opsional)</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Contoh: rudi@email.com">
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="alamat">Alamat (Opsional)</label>
                        <input type="text" name="alamat" id="alamat" value="{{ old('alamat') }}" placeholder="Contoh: Jl. Sukolilo No. 12">
                        @error('alamat') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="acts" style="margin-top:16px">
                    <button type="submit" class="btn primary">Simpan</button>
                    <a href="{{ route('customers.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection