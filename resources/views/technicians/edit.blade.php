@extends('layouts.app')

@section('title', 'Edit Teknisi - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Edit <b>{{ $user->name }}</b></h1>
        <a href="{{ route('technicians.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card">
        <div class="bd">
            <form action="{{ route('technicians.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid">
                    <div>
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="email">Email Login</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="role">Peran (Hak Akses)</label>
                        <select name="role" id="role" required>
                            <option value="teknisi" {{ old('role', $user->role) === 'teknisi' ? 'selected' : '' }}>Teknisi</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div></div>
                    <div>
                        <label for="password">Password Baru (Opsional)</label>
                        <input type="password" name="password" id="password" placeholder="Kosongkan jika tidak diganti">
                        @error('password') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="acts" style="margin-top:16px">
                    <button type="submit" class="btn primary">Simpan Perubahan</button>
                    <a href="{{ route('technicians.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection