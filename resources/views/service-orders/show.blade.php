@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $order->kode_servis . ' - ServisGadget')

@section('content')
    @php
        $biayaPrioritas = (int) ($order->biaya_prioritas ?? 0);
        $urgensi = (int) ($order->urgensi ?? 1);
    @endphp

    <div class="crumb">
        <h1>Detail Transaksi <b>{{ $order->kode_servis }}</b></h1>
        <div class="acts">
            <a href="{{ route('service-orders.index') }}" class="btn">Kembali</a>
        </div>
    </div>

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
    @elseif ($order->status === 'dibatalkan')
        <div class="alert-error">
            Transaksi <strong>{{ $order->kode_servis }}</strong> telah dibatalkan. Stok sparepart yang digunakan telah dikembalikan.
        </div>
    @endif

    <div class="card gap">
        <div class="hd">
            <span>Informasi Servis</span>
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
        </div>
        <div class="bd">
            <div class="grid">
                <div>
                    <label>Kode Servis</label>
                    <div><strong>{{ $order->kode_servis }}</strong></div>
                </div>
                <div>
                    <label>Pelanggan</label>
                    <div>{{ $order->customer->nama ?? '-' }} ({{ $order->customer->no_hp ?? '-' }})</div>
                </div>
                <div>
                    <label>Teknisi Penanggung Jawab</label>
                    <div>{{ $order->user->name ?? 'Menunggu Teknisi' }}</div>
                </div>
                <div>
                    <label>Perangkat &amp; Layanan</label>
                    <div>{{ $order->nama_perangkat }} — {{ $order->serviceType->nama_layanan ?? '-' }}</div>
                </div>
                <div>
                    <label>Paket Layanan &amp; Urgensi</label>
                    <div>
                        @if ($urgensi === 5)
                            <span class="badge b-red">Express (+Rp 50.000)</span>
                        @elseif ($urgensi === 3)
                            <span class="badge b-yellow">Prioritas (+Rp 25.000)</span>
                        @else
                            <span class="badge b-gray">Reguler (Rp 0)</span>
                        @endif
                    </div>
                </div>
                <div>
                    <label>Tanggal Masuk / Estimasi Selesai</label>
                    <div>{{ $order->tanggal_masuk ?? '-' }} s.d. {{ $order->estimasi_selesai ?? '-' }}</div>
                </div>
                <div class="full">
                    <label>Keluhan</label>
                    <div>{{ $order->keluhan ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card gap">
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
                        <td><strong>Jasa Servis:</strong> {{ $order->serviceType->nama_layanan ?? '-' }}</td>
                        <td>1</td>
                        <td>Rp {{ number_format((int) $order->biaya_jasa, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format((int) $order->biaya_jasa, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Biaya Layanan Prioritas:</strong> {{ $order->label_urgensi }}</td>
                        <td>1</td>
                        <td>Rp {{ number_format($biayaPrioritas, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($biayaPrioritas, 0, ',', '.') }}</td>
                    </tr>
                    @forelse ($order->items as $item)
                        <tr>
                            <td>Sparepart: {{ $item->sparepart->nama_part ?? 'Part' }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>Rp {{ number_format((int) $item->harga_satuan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((int) $item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="color:var(--muted);">Tanpa tambahan sparepart.</td>
                        </tr>
                    @endforelse
                    <tr style="background:#f8fafc;">
                        <td colspan="3" style="text-align:right;"><strong>Total Biaya</strong></td>
                        <td><strong style="color:var(--blue);font-size:16px;">Rp {{ number_format((int) $order->total_biaya, 0, ',', '.') }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection