@extends('layouts.app')

@section('title', 'Transaksi Servis - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Transaksi <b>Servis</b></h1>
        <a href="{{ route('service-orders.create') }}" class="btn primary">+ Buat Transaksi Servis</a>
    </div>
    <div class="card gap">
        <div class="bd" style="padding:14px 16px;">
            <form action="{{ route('service-orders.index') }}" method="GET">
                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, pelanggan, teknisi, perangkat, layanan, atau status..." style="flex:1 1 240px;">
                    <button type="submit" class="btn primary">Cari</button>
                    @if (request()->filled('search'))
                        <a href="{{ route('service-orders.index') }}" class="btn">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card gap">
        <div class="scroll">
            <table style="min-width:800px">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Teknisi</th>
                        <th>Perangkat</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php
                            $isAdmin = auth()->user()->role === 'admin';
                            $isTeknisi = auth()->user()->role === 'teknisi';
                            $isOwner = $order->user_id && (string) $order->user_id === (string) auth()->id();
                            $isOpenPool = empty($order->user_id) && $order->status === 'diterima';
                            $isFinal = in_array($order->status, ['dibatalkan', 'diambil']);
                        @endphp
                        <tr>
                            <td><strong>{{ $order->kode_servis }}</strong></td>
                            <td>{{ $order->customer->nama ?? '-' }}</td>
                            <td>
                                @if ($order->user)
                                    {{ $order->user->name }}
                                    @if ($isOwner)
                                        <span class="badge b-blue" style="margin-left:4px;">Anda</span>
                                    @endif
                                @else
                                    <span style="color:var(--muted);font-style:italic;">Menunggu Teknisi</span>
                                @endif
                            </td>
                            <td class="dev">
                                {{ $order->nama_perangkat }}
                                <small>{{ $order->serviceType->nama_layanan ?? '-' }}</small>
                            </td>
                            <td>Rp {{ number_format($order->total_biaya, 0, ',', '.') }}</td>
                            <td>
                                @if ($order->status === 'diterima')
                                    <span class="badge b-blue">Diterima</span>
                                @elseif ($order->status === 'dikerjakan')
                                    <span class="badge b-yellow">Dikerjakan</span>
                                @elseif ($order->status === 'dibatalkan')
                                    <span class="badge b-red">Dibatalkan</span>
                                @elseif ($order->status === 'selesai')
                                    <span class="badge b-green">Selesai</span>
                                @else
                                    <span class="badge b-gray">Diambil</span>
                                @endif
                            </td>
                            <td>
                                <div class="acts">
                                    <a href="{{ route('service-orders.show', $order->id) }}" class="btn">Detail</a>

                                    {{-- Teknisi mengambil tugas dari antrean terbuka --}}
                                    @if ($isTeknisi && $isOpenPool)
                                        <form action="{{ route('service-orders.claim', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn info">Ambil Tugas</button>
                                        </form>
                                    @endif

                                    {{-- Edit: Admin (selama belum final) atau Teknisi pemilik (selama masih dikerjakan) --}}
                                    @if (!$isFinal && ($isAdmin || ($isOwner && $order->status === 'dikerjakan')))
                                        <a href="{{ route('service-orders.edit', $order->id) }}" class="btn">Edit</a>
                                    @endif

                                    {{-- Tandai Selesai: Teknisi pemilik atau Admin saat sedang dikerjakan --}}
                                    @if ($order->status === 'dikerjakan' && $order->user_id && ($isAdmin || $isOwner))
                                        <form action="{{ route('service-orders.selesai', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn ok">Tandai Selesai</button>
                                        </form>
                                    @endif

                                    {{-- Tandai Diambil (Serahkan ke Pelanggan): Khusus Admin saat status sudah selesai --}}
                                    @if ($isAdmin && $order->status === 'selesai')
                                        <form action="{{ route('service-orders.ambil', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Konfirmasi perangkat sudah diserahkan dan dibayar oleh pelanggan?')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn info">Tandai Diambil</button>
                                        </form>
                                    @endif

                                    {{-- Batalkan: Khusus Admin saat masih diterima/dikerjakan --}}
                                    @if ($isAdmin && in_array($order->status, ['diterima', 'dikerjakan']))
                                        <form action="{{ route('service-orders.batal', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan transaksi ini? Stok sparepart akan dikembalikan.')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn del">Batalkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="color:var(--muted);text-align:center;padding:24px;">
                                Belum ada transaksi servis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $orders->links() }}
@endsection