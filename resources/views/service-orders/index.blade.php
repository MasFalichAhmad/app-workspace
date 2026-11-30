@extends('layouts.app')

@section('title', 'Transaksi Servis - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Transaksi <b>Servis</b></h1>
        <a href="{{ route('service-orders.create') }}" class="btn primary">+ Buat Transaksi Servis</a>
    </div>

    <div class="card gap">
        <div class="scroll">
            <table style="min-width:900px">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Teknisi</th>
                        <th>Perangkat</th>
                        <th>Sparepart</th>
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
                            <td>
                                @forelse ($order->items as $item)
                                    <div>{{ $item->sparepart->nama_part ?? 'Part' }} &times;{{ $item->qty }}</div>
                                @empty
                                    <span style="color:var(--muted)">Tanpa sparepart</span>
                                @endforelse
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
                                    <span class="badge b-green">Diambil</span>
                                @endif
                            </td>
                            <td>
                                <div class="acts">
                                    <a href="{{ route('service-orders.show', $order->id) }}" class="btn">Detail</a>

                                    @if ($isTeknisi && $isOpenPool)
                                        <form action="{{ route('service-orders.claim', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn primary">Ambil Tugas</button>
                                        </form>
                                    @endif

                                    @if ($order->status !== 'dibatalkan' && ($isAdmin || $isOwner))
                                        <a href="{{ route('service-orders.edit', $order->id) }}" class="btn">Edit</a>
                                    @endif

                                    @if ($order->status === 'dikerjakan' && $order->user_id && ($isAdmin || $isOwner))
                                        <form action="{{ route('service-orders.selesai', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn ok">Tandai Selesai</button>
                                        </form>
                                    @endif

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
                            <td colspan="8" style="color:var(--muted);text-align:center;padding:24px;">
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