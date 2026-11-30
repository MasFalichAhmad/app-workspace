@extends('layouts.app')

@section('title', 'Teknisi & Staf - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Data <b>Teknisi &amp; Staf</b></h1>
        <a href="{{ route('technicians.create') }}" class="btn primary">+ Tambah Teknisi</a>
    </div>

    <div class="card">
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email Login</th>
                        <th>Peran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td>
                                <strong>{{ $u->name }}</strong>
                                @if ($u->id === auth()->id())
                                    <span class="badge b-blue" style="margin-left:6px;">Anda</span>
                                @endif
                            </td>
                            <td>{{ $u->email }}</td>
                            <td>
                                @if ($u->role === 'admin')
                                    <span class="badge b-blue">Admin</span>
                                @else
                                    <span class="badge b-green">Teknisi</span>
                                @endif
                            </td>
                            <td>
                                <div class="acts">
                                    <a href="{{ route('technicians.edit', $u->id) }}" class="btn">Edit</a>
                                    @if ($u->id !== auth()->id())
                                        <form action="{{ route('technicians.destroy', $u->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn del">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="color:var(--muted);text-align:center;padding:24px;">
                                Belum ada data teknisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $users->links() }}
@endsection