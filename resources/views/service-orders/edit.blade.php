@extends('layouts.app')

@section('title', 'Edit Transaksi Servis - ServisGadget')

@section('content')
    @php
        $isAdmin = auth()->user()->role === 'admin';
        $biayaJasa = (int) $order->biaya_jasa;
        $totalSparepart = (int) $order->total_sparepart;
        $biayaPrioritas = (int) ($order->biaya_prioritas ?? 0);
    @endphp

    <div class="crumb">
        <h1>Edit Transaksi <b>{{ $order->kode_servis }}</b></h1>
        <a href="{{ route('service-orders.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card gap">
        <div class="bd">
            <div style="display:flex;gap:24px;flex-wrap:wrap;font-size:14px;">
                <div><span style="color:var(--muted)">Pelanggan:</span> <strong>{{ $order->customer->nama ?? '-' }}</strong></div>
                <div><span style="color:var(--muted)">Perangkat:</span> <strong>{{ $order->nama_perangkat }}</strong></div>
                <div><span style="color:var(--muted)">Layanan:</span> <strong>{{ $order->serviceType->nama_layanan ?? '-' }}</strong></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="bd">
            <form action="{{ route('service-orders.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid">
                    @if ($isAdmin)
                        <div>
                            <label for="user_id">Teknisi Penanggung Jawab</label>
                            <select name="user_id" id="user_id">
                                <option value="">Kembalikan ke antrean terbuka</option>
                                @foreach ($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ old('user_id', $order->user_id) == $tech->id ? 'selected' : '' }}>
                                        {{ $tech->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="error">{{ $message }}</div> @enderror
                        </div>
                    @endif

                    <div>
                        <label for="status">Status Pengerjaan</label>
                        <select name="status" id="status" required>
                            @if ($isAdmin)
                                <option value="diterima" {{ old('status', $order->status) === 'diterima' ? 'selected' : '' }}>Diterima</option>
                            @endif
                            <option value="dikerjakan" {{ old('status', $order->status) === 'dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                            <option value="selesai" {{ old('status', $order->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            @if ($isAdmin)
                                <option value="diambil" {{ old('status', $order->status) === 'diambil' ? 'selected' : '' }}>Diambil</option>
                            @endif
                        </select>
                        @error('status') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="estimasi_selesai">Estimasi Selesai</label>
                        <input type="date" name="estimasi_selesai" id="estimasi_selesai" value="{{ old('estimasi_selesai', $order->estimasi_selesai) }}" required>
                        @error('estimasi_selesai') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="urgensi">Paket Layanan &amp; Urgensi</label>
                        <select name="urgensi" id="urgensi" {{ $isAdmin ? 'required' : 'disabled' }}>
                            <option value="1" data-biaya="0" {{ (int) old('urgensi', $order->urgensi) === 1 ? 'selected' : '' }}>
                                Reguler - Normal (+Rp 0)
                            </option>
                            <option value="3" data-biaya="25000" {{ (int) old('urgensi', $order->urgensi) === 3 ? 'selected' : '' }}>
                                Prioritas - Penting (+Rp 25.000)
                            </option>
                            <option value="5" data-biaya="50000" {{ (int) old('urgensi', $order->urgensi) === 5 ? 'selected' : '' }}>
                                Express - Sangat Mendesak (+Rp 50.000)
                            </option>
                        </select>
                        @if (!$isAdmin)
                            <small style="color:var(--muted);display:block;margin-top:4px;">Hanya Admin yang dapat mengubah paket prioritas karena memengaruhi tagihan.</small>
                        @endif
                        @error('urgensi') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="ketersediaan_part">Ketersediaan Sparepart</label>
                        <select name="ketersediaan_part" id="ketersediaan_part" required>
                            <option value="5" {{ (int) old('ketersediaan_part', $order->ketersediaan_part) === 5 ? 'selected' : '' }}>Tersedia / Siap Dikerjakan (5)</option>
                            <option value="3" {{ (int) old('ketersediaan_part', $order->ketersediaan_part) === 3 ? 'selected' : '' }}>Terbatas / Cek Gudang (3)</option>
                            <option value="1" {{ (int) old('ketersediaan_part', $order->ketersediaan_part) === 1 ? 'selected' : '' }}>Kosong / Harus Pesan Dulu (1)</option>
                        </select>
                        @error('ketersediaan_part') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="total">
                    <div>
                        <div>Total Tagihan</div>
                        <small id="edit-rincian" style="color:var(--muted)">
                            Jasa: Rp {{ number_format($biayaJasa, 0, ',', '.') }} |
                            Sparepart: Rp {{ number_format($totalSparepart, 0, ',', '.') }} |
                            Prioritas: Rp {{ number_format($biayaPrioritas, 0, ',', '.') }}
                        </small>
                    </div>
                    <b id="edit-total">Rp {{ number_format($biayaJasa + $totalSparepart + $biayaPrioritas, 0, ',', '.') }}</b>
                </div>

                <div class="acts" style="margin-top:16px;">
                    <button type="submit" class="btn primary">Simpan Perubahan</button>
                    <a href="{{ route('service-orders.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>

    @if ($isAdmin)
        <script>
            (function () {
                const biayaJasa = {{ $biayaJasa }};
                const totalSparepart = {{ $totalSparepart }};
                const urgensiEl = document.getElementById('urgensi');
                const totalEl = document.getElementById('edit-total');
                const rincianEl = document.getElementById('edit-rincian');

                function formatRp(num) {
                    return 'Rp ' + num.toLocaleString('id-ID');
                }

                function updateTotal() {
                    const selected = urgensiEl.options[urgensiEl.selectedIndex];
                    const biayaPrioritas = selected ? (parseInt(selected.dataset.biaya, 10) || 0) : 0;
                    const total = biayaJasa + totalSparepart + biayaPrioritas;

                    totalEl.textContent = formatRp(total);
                    rincianEl.textContent =
                        'Jasa: ' + formatRp(biayaJasa) +
                        ' | Sparepart: ' + formatRp(totalSparepart) +
                        ' | Prioritas: ' + formatRp(biayaPrioritas);
                }

                urgensiEl.addEventListener('change', updateTotal);
                updateTotal();
            })();
        </script>
    @endif
@endsection