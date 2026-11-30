@extends('layouts.app')

@section('title', 'Edit Transaksi - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Edit <b>{{ $order->kode_servis }}</b></h1>
        <a href="{{ route('service-orders.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card">
        <div class="hd">Perbarui Status &amp; Prioritas</div>
        <div class="bd">
            <form action="{{ route('service-orders.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid">
                    <div>
                        <label>Perangkat</label>
                        <input type="text" value="{{ $order->nama_perangkat }}" disabled>
                    </div>
                    <div>
                        <label for="status">Status Pengerjaan</label>
                        <select name="status" id="status" required>
                            @foreach (['diterima', 'dikerjakan', 'selesai', 'diambil'] as $st)
                                <option value="{{ $st }}" {{ old('status', $order->status) === $st ? 'selected' : '' }}>
                                    {{ ucfirst($st) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="estimasi_selesai">Estimasi Selesai</label>
                        <input type="date" name="estimasi_selesai" id="estimasi_selesai" value="{{ old('estimasi_selesai', $order->estimasi_selesai) }}" required>
                    </div>
                    <div>
                        <label for="urgensi">Tingkat Urgensi</label>
                        <select name="urgensi" id="urgensi" required>
                            <option value="1" {{ old('urgensi', $order->urgensi) == 1 ? 'selected' : '' }}>Reguler</option>
                            <option value="3" {{ old('urgensi', $order->urgensi) == 3 ? 'selected' : '' }}>Prioritas</option>
                            <option value="5" {{ old('urgensi', $order->urgensi) == 5 ? 'selected' : '' }}>Express</option>
                        </select>
                    </div>
                    <div>
                        <label for="ketersediaan_part">Ketersediaan Part</label>
                        <select name="ketersediaan_part" id="ketersediaan_part" required>
                            <option value="5" {{ old('ketersediaan_part', $order->ketersediaan_part) == 5 ? 'selected' : '' }}>Ready Stock</option>
                            <option value="3" {{ old('ketersediaan_part', $order->ketersediaan_part) == 3 ? 'selected' : '' }}>Stok Terbatas</option>
                            <option value="1" {{ old('ketersediaan_part', $order->ketersediaan_part) == 1 ? 'selected' : '' }}>Inden</option>
                        </select>
                    </div>
                @if (auth()->user()->role === 'admin')
                    <div>
                        <label for="user_id">Teknisi Penanggung Jawab (Override Admin)</label>
                        <select name="user_id" id="user_id">
                            <option value="">-- Kembalikan ke Antrean Terbuka (Tanpa Teknisi) --</option>
                            @foreach ($technicians as $tech)
                                <option value="{{ $tech->id }}" {{ old('user_id', $order->user_id) == $tech->id ? 'selected' : '' }}>
                                    {{ $tech->name }}
                                </option>
                            @endforeach
                        </select>
                        <small style="color:var(--muted);display:block;margin-top:4px;">
                            Ubah pilihan jika teknisi sebelumnya berhalangan. Kosongkan untuk mengembalikan ke antrean terbuka.
                        </small>
                    </div>
                @else
                    <div>
                        <label>Teknisi Penanggung Jawab</label>
                        <input type="text" value="{{ $order->user->name ?? '-' }}" disabled>
                    </div>
                @endif
                </div>

                <div class="acts" style="margin-top:16px">
                    <button type="submit" class="btn primary">Simpan Perubahan</button>
                    <a href="{{ route('service-orders.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection