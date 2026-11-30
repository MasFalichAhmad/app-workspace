@extends('layouts.app')

@section('title', 'Detail Transaksi - ServisGadget')

@section('content')
    <div class="crumb">
            @if ($order->status === 'selesai')
                <div class="alert-success">
                    Servis <strong>{{ $order->kode_servis }}</strong> telah selesai dikerjakan oleh
                    <strong>{{ $order->user->name ?? '-' }}</strong> pada <strong>{{ $order->tanggal_selesai ?? '-' }}</strong>
                    dan siap diserahkan ke pelanggan.
                </div>
            @elseif ($order->status === 'diambil')
                <div class="alert-success">
                    Servis <strong>{{ $order->kode_servis }}</strong> (dikerjakan oleh <strong>{{ $order->user->name ?? '-' }}</strong>)
                    telah diserahkan ke pelanggan pada tanggal <strong>{{ $order->tanggal_diambil ?? $order->tanggal_selesai ?? '-' }}</strong>.
                </div>
            @endif
        <h1>Detail <b>{{ $order->kode_servis }}</b></h1>
        <div class="acts">
            <a href="{{ route('service-orders.edit', $order->id) }}" class="btn primary">Edit Status</a>
            <a href="{{ route('service-orders.index') }}" class="btn">Kembali</a>
        </div>
    </div>

    <div class="card gap">
        <div class="hd">Informasi Servis</div>
        <div class="bd">
            <div class="grid">
                <div><label>Pelanggan</label><div>{{ $order->customer->nama ?? '-' }} ({{ $order->customer->no_hp ?? '-' }})</div></div>
                <div><label>Teknisi yang Mengerjakan</label><div>{{ $order->user->name ?? 'Menunggu Teknisi' }}</div></div>
                <div><label>Perangkat</label><div>{{ $order->nama_perangkat }}</div></div>
                <div><label>Jenis Layanan</label><div>{{ $order->serviceType->nama_layanan ?? '-' }}</div></div>
                <div class="full"><label>Keluhan</label><div>{{ $order->keluhan }}</div></div>
                <div><label>Tanggal Masuk</label><div>{{ $order->tanggal_masuk }}</div></div>
                <div><label>Estimasi Selesai</label><div>{{ $order->estimasi_selesai }}</div></div>
                <div><label>Status</label><div><strong>{{ ucfirst($order->status) }}</strong></div></div>
                <div><label>Tanggal Selesai</label><div>{{ $order->tanggal_selesai ?? '-' }}</div></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="hd">Rincian Biaya &amp; Sparepart</div>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Jasa: {{ $order->serviceType->nama_layanan ?? '-' }}</td>
                        <td>1</td>
                        <td>Rp {{ number_format($order->biaya_jasa, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($order->biaya_jasa, 0, ',', '.') }}</td>
                    </tr>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>Sparepart: {{ $item->sparepart->nama_part ?? '-' }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" style="text-align:right;font-weight:700;">Total Tagihan</td>
                        <td style="font-weight:700;color:var(--blue);">Rp {{ number_format($order->total_biaya, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection