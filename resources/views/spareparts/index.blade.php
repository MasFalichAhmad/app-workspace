@extends('layouts.app')

@section('title', 'Master Sparepart - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Master <b>Sparepart</b></h1>
        <a href="{{ route('spareparts.create') }}" class="btn primary">+ Tambah Sparepart</a>
    </div>
    <p class="bc" style="margin:-8px 0 14px">Stok &le; 5 ditandai merah.</p>

    <div class="card">
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Kode Part</th>
                        <th>Nama Part</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($spareparts as $part)
                        @php $isLow = $part->stok <= 5; @endphp
                        <tr class="{{ $isLow ? 'lowrow' : '' }}">
                            <td>{{ $part->kode_part }}</td>
                            <td>{{ $part->nama_part }}</td>
                            <td>{{ $part->kategori }}</td>
                            <td>Rp {{ number_format($part->harga, 0, ',', '.') }}</td>
                            <td class="{{ $isLow ? 'low' : '' }}">
                                {{ $part->stok }}
                                @if ($isLow)
                                    <span class="badge b-red">Menipis</span>
                                @endif
                            </td>
                            <td>
                                <div class="acts">
                                    <a href="{{ route('spareparts.edit', $part->id) }}" class="btn">Edit</a>
                                    <form action="{{ route('spareparts.destroy', $part->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus sparepart ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn del">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="color:var(--muted);text-align:center;padding:24px;">
                                Belum ada data sparepart.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $spareparts->links() }}
@endsection