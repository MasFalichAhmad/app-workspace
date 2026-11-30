@extends('layouts.app')

@section('title', 'Tambah Teknisi - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Tambah <b>Teknisi / Staf</b></h1>
        <a href="{{ route('technicians.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card">
        <div class="bd">
            <form action="{{ route('technicians.store') }}" method="POST">
                @csrf
                <div class="grid">
                    <div>
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Joko Santoso" required>
                        @error('name') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="email">Email Login</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Contoh: joko@servis.id" required>
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="role">Peran (Hak Akses)</label>
                        <select name="role" id="role" required>
                            <option value="teknisi" {{ old('role', 'teknisi') === 'teknisi' ? 'selected' : '' }}>Teknisi</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div></div>
                    <div>
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" placeholder="Minimal 6 karakter" required>
                        @error('password') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password" required>
                    </div>
                </div>
                <div class="acts" style="margin-top:16px">
                    <button type="submit" class="btn primary">Simpan Akun</button>
                    <a href="{{ route('technicians.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection