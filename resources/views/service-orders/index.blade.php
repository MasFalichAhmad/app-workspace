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
                        <tr>
                            <td><strong>{{ $order->kode_servis }}</strong></td>
                            <td>{{ $order->customer->nama ?? '-' }}</td>
                            <td>{{ $order->user->name ?? '-' }}</td>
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
                                        @if (in_array($order->status, ['diterima', 'dikerjakan']))
                                            <a href="{{ route('service-orders.edit', $order->id) }}" class="btn">Edit</a>
                                            <form action="{{ route('service-orders.selesai', $order->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn ok">Tandai Selesai</button>
                                            </form>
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