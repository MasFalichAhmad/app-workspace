@extends('layouts.app')

@section('title', 'Buat Transaksi Servis - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Buat <b>Transaksi Servis</b></h1>
        <a href="{{ route('service-orders.index') }}" class="btn">Kembali</a>
    </div>

    <div class="card">
        <div class="bd">
            <form action="{{ route('service-orders.store') }}" method="POST">
                @csrf

                <div class="grid">
                    <div>
                        <label for="customer_id">Pelanggan</label>
                        <select name="customer_id" id="customer_id" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->nama }} ({{ $customer->no_hp ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="service_type_id">Jenis Layanan</label>
                        <select name="service_type_id" id="service_type_id" required>
                            <option value="" data-biaya="0">-- Pilih Layanan --</option>
                            @foreach ($serviceTypes as $type)
                                <option value="{{ $type->id }}" data-biaya="{{ (int) $type->biaya_jasa }}" {{ old('service_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->nama_layanan }} - Rp {{ number_format((int) $type->biaya_jasa, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_type_id') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="nama_perangkat">Nama Perangkat</label>
                        <input type="text" name="nama_perangkat" id="nama_perangkat" value="{{ old('nama_perangkat') }}" placeholder="Contoh: iPhone 13 Pro / Asus ROG" required>
                        @error('nama_perangkat') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    @if (auth()->user()->role === 'admin')
                        <div>
                            <label for="user_id">Tugaskan Teknisi</label>
                            <select name="user_id" id="user_id">
                                <option value="">Default</option>
                                @foreach ($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ old('user_id') == $tech->id ? 'selected' : '' }}>
                                        {{ $tech->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="error">{{ $message }}</div> @enderror
                        </div>
                    @endif

                    <div>
                        <label for="tanggal_masuk">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" id="tanggal_masuk" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
                        @error('tanggal_masuk') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="estimasi_selesai">Estimasi Selesai</label>
                        <input type="date" name="estimasi_selesai" id="estimasi_selesai" value="{{ old('estimasi_selesai', date('Y-m-d', strtotime('+2 days'))) }}" required>
                        @error('estimasi_selesai') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="urgensi">Paket Layanan &amp; Urgensi</label>
                        <select name="urgensi" id="urgensi" required>
                            <option value="1" data-biaya="0" {{ old('urgensi', '1') == '1' ? 'selected' : '' }}>
                                Reguler - Normal (+Rp 0)
                            </option>
                            <option value="3" data-biaya="25000" {{ old('urgensi') == '3' ? 'selected' : '' }}>
                                Prioritas - Penting (+Rp 25.000)
                            </option>
                            <option value="5" data-biaya="50000" {{ old('urgensi') == '5' ? 'selected' : '' }}>
                                Express - Sangat Mendesak (+Rp 50.000)
                            </option>
                        </select>
                        @error('urgensi') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="ketersediaan_part">Ketersediaan Sparepart</label>
                        <select name="ketersediaan_part" id="ketersediaan_part" required>
                            <option value="5" {{ old('ketersediaan_part', '5') == '5' ? 'selected' : '' }}>Tersedia</option>
                            <option value="3" {{ old('ketersediaan_part') == '3' ? 'selected' : '' }}>Terbatas</option>
                            <option value="1" {{ old('ketersediaan_part') == '1' ? 'selected' : '' }}>Kosong</option>
                        </select>
                        @error('ketersediaan_part') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="full">
                        <label for="keluhan">Keluhan Kerusakan</label>
                        <textarea name="keluhan" id="keluhan" rows="3" placeholder="Jelaskan kondisi dan keluhan perangkat..." required>{{ old('keluhan') }}</textarea>
                        @error('keluhan') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="full">
                        <fieldset>
                            <legend>Opsi Tambahan Sparepart</legend>
                            <div class="parts">
                                @forelse ($spareparts as $part)
                                    @php
                                        $checked = in_array($part->id, old('sparepart_ids', []));
                                        $oldQty = old("qtys.{$part->id}", 1);
                                    @endphp
                                    <div class="part">
                                        <input type="checkbox"
                                            name="sparepart_ids[]"
                                            value="{{ $part->id }}"
                                            data-harga="{{ (int) $part->harga }}"
                                            class="part-check"
                                            {{ $checked ? 'checked' : '' }}>
                                        <span>{{ $part->nama_part }}</span>
                                        <em>Rp {{ number_format((int) $part->harga, 0, ',', '.') }} (Stok: {{ (int) $part->stok }})</em>
                                        <input type="number"
                                            name="qtys[{{ $part->id }}]"
                                            value="{{ $oldQty }}"
                                            min="1"
                                            max="{{ (int) $part->stok }}"
                                            class="part-qty">
                                    </div>
                                @empty
                                    <div style="color:var(--muted);font-size:13px;">Belum ada sparepart dengan stok tersedia.</div>
                                @endforelse
                            </div>
                        </fieldset>
                        @error('sparepart_ids') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="total">
                    <div>
                        <div>Estimasi Total Biaya</div>
                        <small id="total-rincian" style="color:var(--muted)">Jasa: Rp 0 | Sparepart: Rp 0 | Prioritas: Rp 0</small>
                    </div>
                    <b id="total-display">Rp 0</b>
                </div>

                <div class="acts" style="margin-top:16px;">
                    <button type="submit" class="btn primary">Simpan Transaksi</button>
                    <a href="{{ route('service-orders.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const serviceEl = document.getElementById('service_type_id');
            const urgensiEl = document.getElementById('urgensi');
            const totalDisplay = document.getElementById('total-display');
            const totalRincian = document.getElementById('total-rincian');

            function formatRp(num) {
                return 'Rp ' + num.toLocaleString('id-ID');
            }

            function hitungTotal() {
                const selectedService = serviceEl.options[serviceEl.selectedIndex];
                const biayaJasa = selectedService ? (parseInt(selectedService.dataset.biaya, 10) || 0) : 0;

                const selectedUrgensi = urgensiEl.options[urgensiEl.selectedIndex];
                const biayaPrioritas = selectedUrgensi ? (parseInt(selectedUrgensi.dataset.biaya, 10) || 0) : 0;

                let totalSparepart = 0;
                document.querySelectorAll('.part').forEach(function (row) {
                    const check = row.querySelector('.part-check');
                    const qtyInput = row.querySelector('.part-qty');
                    if (check && check.checked) {
                        const harga = parseInt(check.dataset.harga, 10) || 0;
                        const qty = Math.max(1, parseInt(qtyInput.value, 10) || 1);
                        totalSparepart += harga * qty;
                    }
                });

                const grandTotal = biayaJasa + totalSparepart + biayaPrioritas;
                totalDisplay.textContent = formatRp(grandTotal);
                totalRincian.textContent =
                    'Jasa: ' + formatRp(biayaJasa) +
                    ' | Sparepart: ' + formatRp(totalSparepart) +
                    ' | Prioritas: ' + formatRp(biayaPrioritas);
            }

            serviceEl.addEventListener('change', hitungTotal);
            urgensiEl.addEventListener('change', hitungTotal);
            document.querySelectorAll('.part-check, .part-qty').forEach(function (el) {
                el.addEventListener('change', hitungTotal);
                el.addEventListener('input', hitungTotal);
            });

            hitungTotal();
        })();
    </script>
@endsection