@extends('layouts.app')

@section('title', 'Laporan Servis - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Laporan <b>Transaksi Servis</b></h1>
        <span class="bc">Home / Laporan</span>
    </div>

    <div class="card">
        <div class="hd">
            <span>Rekapitulasi Seluruh Transaksi</span>
            @if ($meta)
                <span class="bc">Total {{ $meta['total'] ?? 0 }} transaksi</span>
            @endif
        </div>
        <div class="scroll">
            <table style="min-width:860px">
                <thead>
                    <tr>
                        <th>Kode Servis</th>
                        <th>Tanggal Masuk</th>
                        <th>Pelanggan</th>
                        <th>Teknisi</th>
                        <th>Perangkat &amp; Layanan</th>
                        <th>Sparepart</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>{{ $order['kode_servis'] ?? '-' }}</strong></td>
                            <td>{{ $order['tanggal_masuk'] ?? '-' }}</td>
                            <td>{{ $order['customer']['nama'] ?? '-' }}</td>
                            <td>{{ $order['teknisi']['name'] ?? 'Menunggu Teknisi' }}</td>
                            <td class="dev">
                                {{ $order['nama_perangkat'] ?? '-' }}
                                <small>{{ $order['layanan'] ?? '-' }}</small>
                            </td>
                            <td>
                                @if (!empty($order['spareparts']))
                                    @foreach ($order['spareparts'] as $sp)
                                        <div>{{ $sp['nama_part'] ?? 'Part' }} &times;{{ $sp['qty'] ?? 1 }}</div>
                                    @endforeach
                                @else
                                    <span style="color:var(--muted)">-</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($order['total_biaya'] ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @php $st = $order['status'] ?? ''; @endphp
                                @if ($st === 'diterima')
                                    <span class="badge b-blue">Diterima</span>
                                @elseif ($st === 'dikerjakan')
                                    <span class="badge b-yellow">Dikerjakan</span>
                                @elseif ($st === 'dibatalkan')
                                    <span class="badge b-red">Dibatalkan</span>
                                @elseif ($st === 'selesai')
                                    <span class="badge b-green">Selesai</span>
                                @else
                                    <span class="badge b-green">{{ ucfirst($st) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="color:var(--muted);text-align:center;padding:24px;">
                                Tidak ada data laporan (pastikan server API port 8011 sedang berjalan).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($meta && ($meta['last_page'] ?? 1) > 1)
        @php
            $current = $meta['current_page'] ?? 1;
            $last = $meta['last_page'] ?? 1;
        @endphp
        <div class="pagination">
            @if ($current > 1)
                <a href="{{ route('service-orders.report', ['page' => $current - 1]) }}">&laquo; Sebelumnya</a>
            @else
                <span style="color:var(--muted)">&laquo; Sebelumnya</span>
            @endif

            <span class="pagination-current">Hal {{ $current }} / {{ $last }}</span>

            @if ($current < $last)
                <a href="{{ route('service-orders.report', ['page' => $current + 1]) }}">Berikutnya &raquo;</a>
            @else
                <span style="color:var(--muted)">Berikutnya &raquo;</span>
            @endif
        </div>
    @endif
@endsection