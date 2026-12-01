@extends('layouts.app')

@section('title', 'Laporan Servis - ServisGadget')

@section('content')
    @php
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $currentYear = (int) date('Y');
        $hasFilter = request()->filled('search') || request()->filled('date') || request()->filled('month') || request()->filled('year');

        if (request()->filled('date')) {
            $periodeLabel = 'Tanggal ' . request('date');
        } elseif (request()->filled('month')) {
            $namaBulan = $months[(int) request('month')] ?? request('month');
            $tahunAktif = request('year') ?: $currentYear;
            $periodeLabel = $namaBulan . ' ' . $tahunAktif;
        } elseif (request()->filled('year')) {
            $periodeLabel = 'Tahun ' . request('year');
        } else {
            $periodeLabel = 'Semua Periode';
        }

        if (request()->filled('search')) {
            $periodeLabel .= ' · Pencarian: "' . request('search') . '"';
        }
    @endphp

    <div class="crumb">
        <h1>Laporan <b>Transaksi Servis</b></h1>
        <span class="bc">{{ $periodeLabel }}</span>
    </div>

    <div class="card gap">
        <div class="bd">
            <form action="{{ route('service-orders.report') }}" method="GET">
                <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:end;">
                    <div style="flex:2 1 220px;">
                        <label for="search">Cari Transaksi</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Kode, perangkat, pelanggan, teknisi...">
                    </div>
                    <div style="flex:1 1 150px;">
                        <label for="date">Tanggal Spesifik</label>
                        <input type="date" name="date" id="date" value="{{ request('date') }}">
                    </div>
                    <div style="flex:1 1 140px;">
                        <label for="month">Bulan</label>
                        <select name="month" id="month">
                            <option value="">Semua Bulan</option>
                            @foreach ($months as $num => $name)
                                <option value="{{ $num }}" {{ (string) request('month') === (string) $num ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div style="flex:1 1 120px;">
                        <label for="year">Tahun</label>
                        <select name="year" id="year">
                            <option value="">Semua Tahun</option>
                            @for ($y = $currentYear; $y >= $currentYear - 4; $y--)
                                <option value="{{ $y }}" {{ (string) request('year') === (string) $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="acts" style="flex:0 0 auto;">
                        <button type="submit" class="btn primary">Filter</button>
                        @if ($hasFilter)
                            <a href="{{ route('service-orders.report') }}" class="btn">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:16px;">
        <div class="card">
            <div class="bd" style="padding:16px 20px;">
                <div style="font-size:13px;color:var(--muted);margin-bottom:4px;">Total Omset ({{ $periodeLabel }})</div>
                <div style="font-size:24px;font-weight:700;color:var(--blue);line-height:1.2;">
                    Rp {{ number_format($summary['total_omzet'] ?? 0, 0, ',', '.') }}
                </div>
                <small style="color:var(--muted);display:block;margin-top:6px;">
                    Dari {{ $summary['transaksi_selesai'] ?? 0 }} transaksi selesai &amp; diambil
                </small>
            </div>
        </div>
        <div class="card">
            <div class="bd" style="padding:16px 20px;">
                <div style="font-size:13px;color:var(--muted);margin-bottom:4px;">Total Transaksi</div>
                <div style="font-size:24px;font-weight:700;line-height:1.2;">
                    {{ $summary['total_transaksi'] ?? 0 }}
                </div>
                <small style="color:var(--muted);display:block;margin-top:6px;">
                    {{ $summary['transaksi_proses'] ?? 0 }} sedang diproses &middot; {{ $summary['transaksi_selesai'] ?? 0 }} selesai/diambil
                </small>
            </div>
        </div>
        <div class="card">
            <div class="bd" style="padding:16px 20px;">
                <div style="font-size:13px;color:var(--muted);margin-bottom:4px;">Transaksi Dibatalkan</div>
                <div style="font-size:24px;font-weight:700;color:var(--red);line-height:1.2;">
                    {{ $summary['transaksi_dibatalkan'] ?? 0 }}
                </div>
                <small style="color:var(--muted);display:block;margin-top:6px;">
                    Tidak dihitung ke dalam total omzet
                </small>
            </div>
        </div>
    </div>

    <div class="card gap">
        <div class="scroll">
            <table style="min-width:920px">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Teknisi</th>
                        <th>Perangkat</th>
                        <th>Sparepart</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php
                            $st = $order['status'] ?? '';
                            $layanan = $order['service_type']['nama_layanan']
                                ?? (is_array($order['layanan'] ?? null) ? ($order['layanan']['nama_layanan'] ?? '-') : ($order['layanan'] ?? '-'));
                            $items = $order['items'] ?? $order['spareparts'] ?? [];
                            $tanggal = $order['tanggal_masuk']
                                ?? (isset($order['created_at']) ? \Carbon\Carbon::parse($order['created_at'])->format('Y-m-d') : '-');
                        @endphp
                        <tr>
                            <td><strong>{{ $order['kode_servis'] ?? '-' }}</strong></td>
                            <td>{{ $tanggal }}</td>
                            <td>{{ $order['customer']['nama'] ?? $order['pelanggan']['nama'] ?? '-' }}</td>
                            <td>{{ $order['teknisi']['name'] ?? $order['user']['name'] ?? 'Menunggu Teknisi' }}</td>
                            <td class="dev">
                                {{ $order['nama_perangkat'] ?? '-' }}
                                <small>{{ $layanan }}</small>
                            </td>
                            <td>
                                @forelse ($items as $item)
                                    <div>{{ $item['nama_part'] ?? $item['sparepart']['nama_part'] ?? 'Part' }} &times;{{ $item['qty'] ?? 1 }}</div>
                                @empty
                                    <span style="color:var(--muted)">Tanpa sparepart</span>
                                @endforelse
                            </td>
                            <td>Rp {{ number_format($order['total_biaya'] ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @if ($st === 'diterima')
                                    <span class="badge b-blue">Diterima</span>
                                @elseif ($st === 'dikerjakan')
                                    <span class="badge b-yellow">Dikerjakan</span>
                                @elseif ($st === 'dibatalkan')
                                    <span class="badge b-red">Dibatalkan</span>
                                @elseif ($st === 'selesai')
                                    <span class="badge b-green">Selesai</span>
                                @else
                                    <span class="badge b-gray">{{ ucfirst($st) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="color:var(--muted);text-align:center;padding:24px;">
                                Tidak ada data laporan yang ditemukan.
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
            $start = max(1, $current - 2);
            $end = min($last, $current + 2);
            $params = request()->query();
        @endphp
        <nav class="pagination" aria-label="Navigasi halaman laporan">
            @if ($current > 1)
                <a href="{{ route('service-orders.report', array_merge($params, ['page' => $current - 1])) }}" class="pg-item" aria-label="Sebelumnya">&lsaquo;</a>
            @else
                <span class="pg-item disabled" aria-disabled="true">&lsaquo;</span>
            @endif

            @if ($start > 1)
                <a href="{{ route('service-orders.report', array_merge($params, ['page' => 1])) }}" class="pg-item">1</a>
                @if ($start > 2)
                    <span class="pg-dots">...</span>
                @endif
            @endif

            @for ($i = $start; $i <= $end; $i++)
                @if ($i == $current)
                    <span class="pg-item active" aria-current="page">{{ $i }}</span>
                @else
                    <a href="{{ route('service-orders.report', array_merge($params, ['page' => $i])) }}" class="pg-item">{{ $i }}</a>
                @endif
            @endfor

            @if ($end < $last)
                @if ($end < $last - 1)
                    <span class="pg-dots">...</span>
                @endif
                <a href="{{ route('service-orders.report', array_merge($params, ['page' => $last])) }}" class="pg-item">{{ $last }}</a>
            @endif

            @if ($current < $last)
                <a href="{{ route('service-orders.report', array_merge($params, ['page' => $current + 1])) }}" class="pg-item" aria-label="Berikutnya">&rsaquo;</a>
            @else
                <span class="pg-item disabled" aria-disabled="true">&rsaquo;</span>
            @endif
        </nav>
    @endif

    <script>
        (function () {
            const dateEl = document.getElementById('date');
            const monthEl = document.getElementById('month');
            const yearEl = document.getElementById('year');

            dateEl.addEventListener('change', function () {
                if (this.value) {
                    monthEl.value = '';
                    yearEl.value = '';
                }
            });

            [monthEl, yearEl].forEach(function (el) {
                el.addEventListener('change', function () {
                    if (this.value) {
                        dateEl.value = '';
                    }
                });
            });
        })();
    </script>
@endsection