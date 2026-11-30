{{-- resources/views/customers/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Pelanggan - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Edit <b>{{ $customer->nama }}</b></h1>
        <a href="{{ route('customers.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card">
        <div class="bd">
            <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid">
                    <div>
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $customer->nama) }}" required>
                        @error('nama') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="no_hp">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $customer->no_hp) }}" required>
                        @error('no_hp') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="email">Email (Opsional)</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $customer->email) }}">
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="alamat">Alamat (Opsional)</label>
                        <input type="text" name="alamat" id="alamat" value="{{ old('alamat', $customer->alamat) }}">
                        @error('alamat') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="acts" style="margin-top:16px">
                    <button type="submit" class="btn primary">Simpan Perubahan</button>
                    <a href="{{ route('customers.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection