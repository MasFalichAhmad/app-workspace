@extends('layouts.app')

@section('title', 'Jenis Layanan - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Master <b>Layanan</b></h1>
        <a href="{{ route('service-types.create') }}" class="btn primary">+ Tambah Layanan</a>
    </div>

    <div class="card gap">
        <div class="bd" style="padding:14px 16px;">
            <form action="{{ route('service-types.index') }}" method="GET">
                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama layanan atau deskripsi..." style="flex:1 1 240px;">
                    <button type="submit" class="btn primary">Cari</button>
                    @if (request()->filled('search'))
                        <a href="{{ route('service-types.index') }}" class="btn">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama Layanan</th>
                        <th>Biaya Jasa</th>
                        <th>Estimasi</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($serviceTypes as $st)
                        <tr>
                            <td><strong>{{ $st->nama_layanan }}</strong></td>
                            <td>Rp {{ number_format($st->biaya_jasa, 0, ',', '.') }}</td>
                            <td>{{ $st->estimasi_hari }} hari</td>
                            <td>{{ $st->deskripsi ?: '-' }}</td>
                            <td>
                                <div class="acts">
                                    <a href="{{ route('service-types.edit', $st->id) }}" class="btn">Edit</a>
                                    <form action="{{ route('service-types.destroy', $st->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jenis layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn del">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="color:var(--muted);text-align:center;padding:24px;">
                                Belum ada data layanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $serviceTypes->links() }}
@endsection