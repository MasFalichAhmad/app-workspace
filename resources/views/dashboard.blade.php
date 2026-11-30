@extends('layouts.app')

@section('title', 'Dashboard - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Dashboard <b>Servis</b></h1>
        <span class="bc">Home / Dashboard</span>
    </div>

    <div class="row r2">
        <div class="big a">
            <b>Rp {{ number_format($stats['total_omzet'] ?? 0, 0, ',', '.') }}</b>
            <span>Total Omzet Selesai</span>
            <img src="{{ asset('images/icons/omzet.png') }}" alt="" class="big-img">
        </div>
        <div class="big b">
            <b>{{ $stats['servis_aktif'] ?? 0 }}</b>
            <span>Servis Aktif</span>
            <img src="{{ asset('images/icons/servis-aktif.png') }}" alt="" class="big-img">
        </div>
    </div>

    <div class="row r2">
        <div class="card mid">
            <div>
                <b>{{ $stats['total_pelanggan'] ?? 0 }}</b>
                <span>Total Pelanggan</span>
            </div>
            <img src="{{ asset('images/icons/pelanggan.png') }}" alt="" class="mid-img">
        </div>
        <div class="card mid">
            <div>
                <b style="color:var(--red)">{{ $stats['stok_menipis'] ?? 0 }}</b>
                <span>Sparepart Stok Menipis (&le;5)</span>
            </div>
            <img src="{{ asset('images/icons/stok-menipis.png') }}" alt="" class="mid-img">
        </div>
    </div>

    <div class="row r4">
        <div class="card mini">
            <div class="mini-box t-blue">
                <img src="{{ asset('images/icons/diterima.png') }}" alt="">
            </div>
            <div>
                <span>Diterima</span>
                <b>{{ $stats['diterima'] ?? 0 }}</b>
            </div>
        </div>
        <div class="card mini">
            <div class="mini-box t-yellow">
                <img src="{{ asset('images/icons/dikerjakan.png') }}" alt="">
            </div>
            <div>
                <span>Dikerjakan</span>
                <b>{{ $stats['dikerjakan'] ?? 0 }}</b>
            </div>
        </div>
        <div class="card mini">
            <div class="mini-box t-green">
                <img src="{{ asset('images/icons/siap-diambil.png') }}" alt="">
            </div>
            <div>
                <span>Siap diambil</span>
                <b>{{ $stats['siap_diambil'] ?? 0 }}</b>
            </div>
        </div>
        <div class="card mini">
            <div class="mini-box t-red">
                <img src="{{ asset('images/icons/diambil.png') }}" alt="">
            </div>
            <div>
                <span>Diambil hari ini</span>
                <b>{{ $stats['diambil_hari_ini'] ?? 0 }}</b>
            </div>
        </div>
    </div>

    <div class="card gap">
        <div class="hd">Rekomendasi Urutan Pengerjaan</div>
        <div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Kode Servis</th>
                        <th>Pelanggan &amp; Perangkat</th>
                        <th>Estimasi Selesai</th>
                        <th>Skor Prioritas (0&ndash;100)</th>
                        <th>Rekomendasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rankings as $row)
                        @php
                            $skor = (float) ($row['skor_saw'] ?? 0);
                        @endphp
                        <tr>
                            <td class="rank">#{{ $loop->iteration }}</td>
                            <td>{{ $row['kode_servis'] }}</td>
                            <td class="dev">
                                {{ $row['pelanggan'] }}
                                <small>{{ $row['nama_perangkat'] }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($row['estimasi_selesai'])->translatedFormat('d M Y') }}</td>
                            <td>
                                <div class="score">
                                    <b>{{ number_format($skor, 1, ',', '.') }}</b>
                                    <div class="bar"><i style="width:{{ min(100, max(0, $skor)) }}%"></i></div>
                                </div>
                            </td>
                            <td>
                                @if ($skor >= 75)
                                    <span class="badge b-red">{{ $row['rekomendasi'] }}</span>
                                @elseif ($skor >= 50)
                                    <span class="badge b-yellow">{{ $row['rekomendasi'] }}</span>
                                @else
                                    <span class="badge b-green">{{ $row['rekomendasi'] }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="color:var(--muted);text-align:center;padding:24px;">
                                Belum ada antrean servis berstatus diterima.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection