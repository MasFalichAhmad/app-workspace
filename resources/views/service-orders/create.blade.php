@extends('layouts.app')

@section('title', 'Buat Transaksi Servis - ServisGadget')

@section('content')
    <div class="crumb">
        <h1>Buat <b>Transaksi Servis</b></h1>
        <a href="{{ route('service-orders.index') }}" class="btn">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali input Anda:</strong>
            <ul style="margin:6px 0 0;padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" id="formcard">
        <div class="hd">Form Transaksi Servis Baru</div>
        <div class="bd">
            <form action="{{ route('service-orders.store') }}" method="POST">
                @csrf
                <div class="grid">
                    <div>
                        <label for="customer_id">Pilih Pelanggan</label>
                        <select name="customer_id" id="customer_id" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->nama }} ({{ $c->no_hp }})
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="service_type_id">Pilih Jenis Layanan</label>
                        <select name="service_type_id" id="service_type_id" required>
                            <option value="" data-biaya="0">-- Pilih Layanan --</option>
                            @foreach ($serviceTypes as $st)
                                <option value="{{ $st->id }}" data-biaya="{{ $st->biaya_jasa }}" {{ old('service_type_id') == $st->id ? 'selected' : '' }}>
                                    {{ $st->nama_layanan }} - Rp {{ number_format($st->biaya_jasa, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_type_id') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    
                    @if (auth()->user()->role === 'admin')
                        <div>
                            <label for="user_id">Tugaskan Teknisi (Opsional)</label>
                            <select name="user_id" id="user_id">
                                <option value="">-- Default --</option>
                                @foreach ($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ old('user_id') == $tech->id ? 'selected' : '' }}>
                                        {{ $tech->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small style="color:var(--muted);display:block;margin-top:4px;">
                                Kosongkan agar teknisi bisa mengambil sendiri. Jika dipilih, status otomatis menjadi Dikerjakan.
                            </small>
                            @error('user_id') <div class="error">{{ $message }}</div> @enderror
                        </div>
                    @endif

                    <div>
                        <label for="nama_perangkat">Nama Perangkat</label>
                        <input type="text" name="nama_perangkat" id="nama_perangkat" value="{{ old('nama_perangkat') }}" placeholder="Contoh: Samsung A54" required>
                        @error('nama_perangkat') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="keluhan">Keluhan</label>
                        <input type="text" name="keluhan" id="keluhan" value="{{ old('keluhan') }}" placeholder="Contoh: Layar retak / baterai cepat habis" required>
                        @error('keluhan') <div class="error">{{ $message }}</div> @enderror
                    </div>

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
                        <label for="urgensi">Tingkat Urgensi</label>
                        <select name="urgensi" id="urgensi" required>
                            <option value="1" {{ old('urgensi') == 1 ? 'selected' : '' }}>Reguler</option>
                            <option value="3" {{ old('urgensi') == 3 ? 'selected' : '' }}>Prioritas</option>
                            <option value="5" {{ old('urgensi') == 5 ? 'selected' : '' }}>Express (Ditunggu)</option>
                        </select>
                    </div>

                    <div>
                        <label for="ketersediaan_part">Ketersediaan Part</label>
                        <select name="ketersediaan_part" id="ketersediaan_part" required>
                            <option value="5" {{ old('ketersediaan_part', 5) == 5 ? 'selected' : '' }}>Ready Stock</option>
                            <option value="3" {{ old('ketersediaan_part') == 3 ? 'selected' : '' }}>Stok Terbatas</option>
                            <option value="1" {{ old('ketersediaan_part') == 1 ? 'selected' : '' }}>Inden / Pesan Dulu</option>
                        </select>
                    </div>

                    <fieldset class="full">
                        <legend>Pilih Sparepart + Qty (Opsional)</legend>
                        <div class="parts">
                            @forelse ($spareparts as $part)
                                <div class="part">
                                    <input type="checkbox"
                                           name="sparepart_ids[]"
                                           value="{{ $part->id }}"
                                           id="part_{{ $part->id }}"
                                           class="part-check"
                                           data-harga="{{ $part->harga }}"
                                           {{ in_array($part->id, old('sparepart_ids', [])) ? 'checked' : '' }}>
                                    <label for="part_{{ $part->id }}" style="margin:0;font-weight:400">
                                        {{ $part->nama_part }} <span style="color:var(--muted);font-size:12px;">(Stok: {{ $part->stok }})</span>
                                    </label>
                                    <em>Rp {{ number_format($part->harga, 0, ',', '.') }}</em>
                                    <input type="number"
                                           name="qtys[{{ $part->id }}]"
                                           class="part-qty"
                                           min="1"
                                           max="{{ $part->stok }}"
                                           value="{{ old('qtys.'.$part->id, 1) }}"
                                           aria-label="Qty {{ $part->nama_part }}">
                                </div>
                            @empty
                                <span style="color:var(--muted);font-size:14px;">Belum ada sparepart yang tersedia.</span>
                            @endforelse
                        </div>
                    </fieldset>
                </div>

                <div class="total">
                    <span>Estimasi total biaya (layanan + sparepart)</span>
                    <b id="total-display">Rp 0</b>
                </div>

                <div class="acts" style="margin-top:16px">
                    <button type="submit" class="btn primary">Simpan Transaksi</button>
                    <a href="{{ route('service-orders.index') }}" class="btn">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const svc = document.getElementById('service_type_id');
            const totalEl = document.getElementById('total-display');
            const formCard = document.getElementById('formcard');

            function formatRp(n) {
                return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
            }

            function calc() {
                const selectedOpt = svc.options[svc.selectedIndex];
                let total = Number(selectedOpt ? selectedOpt.dataset.biaya : 0) || 0;

                document.querySelectorAll('.part').forEach(function (row) {
                    const cb = row.querySelector('.part-check');
                    const qty = row.querySelector('.part-qty');
                    if (cb && cb.checked) {
                        const harga = Number(cb.dataset.harga) || 0;
                        const jumlah = Math.max(1, Number(qty.value) || 1);
                        total += harga * jumlah;
                    }
                });

                totalEl.textContent = formatRp(total);
            }

            formCard.addEventListener('input', calc);
            formCard.addEventListener('change', calc);
            calc();
        })();
    </script>
@endsection