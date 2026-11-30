@extends('layouts.app')

@section('title', 'Data Pelanggan - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Data <b>Pelanggan</b></h1>
        <a href="{{ route('customers.create') }}" class="btn primary">+ Tambah Pelanggan</a>
    </div>
    
    <div class="card gap">
        <div class="bd" style="padding:14px 16px;">
            <form action="{{ route('customers.index') }}" method="GET">
                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, no HP, email, atau alamat..." style="flex:1 1 240px;">
                    <button type="submit" class="btn primary">Cari</button>
                    @if (request()->filled('search'))
                        <a href="{{ route('customers.index') }}" class="btn">Reset</a>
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
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $c)
                        <tr>
                            <td><strong>{{ $c->nama }}</strong></td>
                            <td>{{ $c->no_hp }}</td>
                            <td>{{ $c->email ?: '-' }}</td>
                            <td>{{ $c->alamat ?: '-' }}</td>
                            <td>
                                <div class="acts">
                                    <a href="{{ route('customers.edit', $c->id) }}" class="btn">Edit</a>
                                    <form action="{{ route('customers.destroy', $c->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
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
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $customers->links() }}
@endsection