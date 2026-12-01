<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreServiceOrderRequest;
use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\ServiceType;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\SoftDeletes;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\Regex;
use MongoDB\Laravel\Eloquent\SoftDeletes as MongoSoftDeletes;

class ServiceOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ServiceOrder::with(['customer', 'user', 'serviceType', 'items.sparepart']);

        if ($request->filled('search')) {
            $regex = new Regex(preg_quote(trim($request->search)), 'i');

            $customerIds = $this->findMatchingIds(Customer::class, 'nama', $regex);
            $userIds = $this->findMatchingIds(User::class, 'name', $regex);
            $serviceTypeIds = $this->findMatchingIds(ServiceType::class, 'nama_layanan', $regex);

            $query->where(function ($q) use ($regex, $customerIds, $userIds, $serviceTypeIds) {
                $q->where('kode_servis', '=', $regex)
                    ->orWhere('nama_perangkat', '=', $regex)
                    ->orWhere('status', '=', $regex);

                if (!empty($customerIds)) {
                    $q->orWhereIn('customer_id', $customerIds);
                }

                if (!empty($userIds)) {
                    $q->orWhereIn('user_id', $userIds);
                }

                if (!empty($serviceTypeIds)) {
                    $q->orWhereIn('service_type_id', $serviceTypeIds);
                }
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('service-orders.index', compact('orders'));
    }

    private function findMatchingIds(string $modelClass, string $column, Regex $regex): array
    {
        $uses = class_uses_recursive($modelClass);
        $hasSoftDeletes = in_array(SoftDeletes::class, $uses, true)
            || in_array(MongoSoftDeletes::class, $uses, true);

        $builder = $hasSoftDeletes ? $modelClass::withTrashed() : $modelClass::query();

        $ids = [];
        foreach ($builder->where($column, '=', $regex)->get(['_id']) as $record) {
            $strId = (string) ($record->id ?? $record->_id ?? $record->getKey());
            if ($strId !== '') {
                $ids[] = $strId;
                if (preg_match('/^[a-f0-9]{24}$/i', $strId)) {
                    $ids[] = new ObjectId($strId);
                }
            }
        }

        return $ids;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('nama')->get();
        $serviceTypes = ServiceType::orderBy('nama_layanan')->get();
        $spareparts = Sparepart::orderBy('nama_part')
            ->get()
            ->filter(fn ($part) => (int) $part->stok > 0)
            ->values();
        $technicians = User::where('role', 'teknisi')->orderBy('name')->get();

        return view('service-orders.create', compact('customers', 'serviceTypes', 'spareparts', 'technicians'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceOrderRequest $request)
    {
        $validated = $request->validated();
        $serviceType = ServiceType::findOrFail($validated['service_type_id']);

        $selectedParts = $validated['sparepart_ids'] ?? [];
        $qtys = $validated['qtys'] ?? [];

        // validasi sparepart stock sebelum save
        $itemsToInsert = [];
        $totalSparepart = 0;

        foreach ($selectedParts as $partId) {
            $qty = max(1, (int) ($qtys[$partId] ?? 1));
            $part = Sparepart::findOrFail($partId);
            $stokSaatIni = (int) $part->stok;
            $hargaSatuan = (int) $part->harga;

            if ($stokSaatIni < $qty) {
                return back()->withInput()
                    ->withErrors(['sparepart_ids' => "Stok {$part->nama_part} tidak mencukupi (tersisa {$stokSaatIni})."]);
            }

            $subtotal = $hargaSatuan * $qty;
            $totalSparepart += $subtotal;
            $itemsToInsert[] = [
                'part' => $part,
                'qty' => $qty,
                'harga_satuan' => $hargaSatuan,
                'subtotal' => $subtotal,
            ];
        }

        // save header transaksi
        $biayaJasa = (int) $serviceType->biaya_jasa;
        $urgensi = (int) $validated['urgensi'];
        $biayaPrioritas = ServiceOrder::hitungBiayaPrioritas($urgensi);

        $assignedUserId = null;
        if (auth()->user()->role === 'admin' && $request->filled('user_id')) {
            $technician = User::where('_id', $request->input('user_id'))
                ->where('role', 'teknisi')
                ->first();

            if ($technician) {
                $assignedUserId = $technician->id;
            }
        }

        $initialStatus = $assignedUserId ? 'dikerjakan' : 'diterima';

        $order = ServiceOrder::create([
            'kode_servis' => 'SRV-'.date('Ymd').'-'.rand(100, 999),
            'customer_id' => $validated['customer_id'],
            'user_id' => $assignedUserId,
            'service_type_id' => $serviceType->id,
            'nama_perangkat' => $validated['nama_perangkat'],
            'keluhan' => $validated['keluhan'],
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'estimasi_selesai' => $validated['estimasi_selesai'],
            'tanggal_selesai' => null,
            'biaya_jasa' => $biayaJasa,
            'total_sparepart' => $totalSparepart,
            'biaya_prioritas' => $biayaPrioritas,
            'total_biaya' => $biayaJasa + $totalSparepart + $biayaPrioritas,
            'status' => $initialStatus,
            'urgensi' => $urgensi,
            'ketersediaan_part' => (int) $validated['ketersediaan_part'],
        ]);

        foreach ($itemsToInsert as $row) {
            $order->items()->create([
                'sparepart_id' => $row['part']->id,
                'qty' => $row['qty'],
                'harga_satuan' => $row['harga_satuan'],
                'subtotal' => $row['subtotal'],
            ]);

            $row['part']->update([
                'stok' => max(0, (int) $row['part']->stok - (int) $row['qty']),
            ]);
        }

        return redirect()->route('service-orders.index')
            ->with('success', "Transaksi {$order->kode_servis} berhasil dibuat dan stok sparepart diperbarui.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = ServiceOrder::with(['customer', 'user', 'serviceType', 'items.sparepart'])->findOrFail($id);

        return view('service-orders.show', compact('order'));
    }

    public function claim(string $id)
    {
        if (auth()->user()->role !== 'teknisi') {
            return redirect()->route('service-orders.index')
                ->with('error', 'Hanya teknisi yang dapat mengambil tugas dari antrean.');
        }

        $updated = ServiceOrder::where('_id', $id)
            ->whereNull('user_id')
            ->where('status', 'diterima')
            ->update([
                'user_id' => auth()->id(),
                'status' => 'dikerjakan',
            ]);

        if (!$updated) {
            return redirect()->route('service-orders.index')
                ->with('error', 'Tugas ini sudah diambil teknisi lain atau tidak lagi berada di antrean.');
        }

        return redirect()->route('service-orders.index')
            ->with('success', 'Tugas berhasil diambil. Status kini menjadi Dikerjakan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $order = ServiceOrder::findOrFail($id);

        if (in_array($order->status, ['dibatalkan', 'diambil'])) {
            return redirect()->route('service-orders.index')
                ->with('error', 'Transaksi yang sudah diambil atau dibatalkan bersifat final dan tidak dapat diubah.');
        }

        $isAdmin = auth()->user()->role === 'admin';
        $isOwner = $order->user_id && (string) $order->user_id === (string) auth()->id();

        if (!$isAdmin && !$isOwner) {
            return redirect()->route('service-orders.index')
                ->with('error', 'Akses ditolak. Anda hanya dapat mengubah tugas yang sedang Anda kerjakan.');
        }

        $technicians = User::where('role', 'teknisi')->orderBy('name')->get();

        return view('service-orders.edit', compact('order', 'technicians'));
    }

/**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = ServiceOrder::findOrFail($id);

        if (in_array($order->status, ['dibatalkan', 'diambil'])) {
            return redirect()->route('service-orders.index')
                ->with('error', 'Transaksi yang sudah diambil atau dibatalkan bersifat final dan tidak dapat diubah.');
        }

        $isAdmin = auth()->user()->role === 'admin';
        $isOwner = $order->user_id && (string) $order->user_id === (string) auth()->id();

        if (!$isAdmin && !$isOwner) {
            return redirect()->route('service-orders.index')
                ->with('error', 'Akses ditolak. Anda tidak memiliki izin mengubah transaksi ini.');
        }

        $validated = $request->validate([
            'user_id' => 'nullable|string',
            'status' => 'required|in:diterima,dikerjakan,selesai,diambil',
            'estimasi_selesai' => 'required|date',
            'urgensi' => $isAdmin ? 'required|integer|in:1,3,5' : 'nullable|integer|in:1,3,5',
            'ketersediaan_part' => 'required|integer|in:1,3,5',
        ]);

        $data = [
            'status' => $validated['status'],
            'estimasi_selesai' => $validated['estimasi_selesai'],
            'ketersediaan_part' => (int) $validated['ketersediaan_part'],
        ];

        if ($isAdmin) {
            $urgensi = (int) $validated['urgensi'];
            $biayaPrioritas = ServiceOrder::hitungBiayaPrioritas($urgensi);

            $data['urgensi'] = $urgensi;
            $data['biaya_prioritas'] = $biayaPrioritas;
            $data['total_biaya'] = (int) $order->biaya_jasa + (int) $order->total_sparepart + $biayaPrioritas;

            if ($request->filled('user_id')) {
                $tech = User::where('_id', $request->input('user_id'))
                    ->where('role', 'teknisi')
                    ->first();

                $data['user_id'] = $tech ? $tech->id : $order->user_id;

                if ($data['user_id'] && $data['status'] === 'diterima') {
                    $data['status'] = 'dikerjakan';
                }
            } else {
                $data['user_id'] = null;
                $data['status'] = 'diterima';
                $data['tanggal_selesai'] = null;
            }
        }

        if (in_array($data['status'], ['selesai', 'diambil']) && empty($order->tanggal_selesai)) {
            $data['tanggal_selesai'] = now()->toDateString();
        }

        if ($data['status'] === 'diambil' && empty($order->tanggal_diambil)) {
            $data['tanggal_diambil'] = now()->toDateString();
        }

        $order->update($data);

        return redirect()->route('service-orders.index')
            ->with('success', 'Data transaksi servis berhasil diperbarui.');
    }

    public function tandaiSelesai(string $id)
    {
        $order = ServiceOrder::findOrFail($id);

        $isAdmin = auth()->user()->role === 'admin';
        $isOwner = $order->user_id && (string) $order->user_id === (string) auth()->id();

        if (!$isAdmin && !$isOwner) {
            return redirect()->route('service-orders.index')
                ->with('error', 'Akses ditolak. Hanya teknisi penanggung jawab atau Admin yang dapat menyelesaikan tugas ini.');
        }

        if (empty($order->user_id)) {
            return redirect()->route('service-orders.index')
                ->with('error', 'Pesanan belum memiliki teknisi. Ambil atau tugaskan teknisi terlebih dahulu.');
        }

        if (!in_array($order->status, ['diterima', 'dikerjakan'])) {
            return redirect()->route('service-orders.index')
                ->with('error', 'Status transaksi tidak dapat ditandai selesai.');
        }

        $order->update([
            'status' => 'selesai',
            'tanggal_selesai' => now()->toDateString(),
        ]);

        return redirect()->route('service-orders.index')
            ->with('success', "Transaksi {$order->kode_servis} telah ditandai selesai.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = ServiceOrder::with('items.sparepart')->findOrFail($id);

        // Kembalikan stock sparepart sebelum menghapus transaksi
        foreach ($order->items as $item) {
            if ($item->sparepart) {
                $item->sparepart->update([
                    'stok' => (int) $item->sparepart->stok + (int) $item->qty,
                ]);
            }
        }

        $order->items()->delete();
        $order->delete();

        return redirect()->route('service-orders.index')
            ->with('success', 'Transaksi dihapus dan stok sparepart telah dikembalikan.');
    }

    public function report(Request $request)
    {
        $baseUrl = config('services.internal_api.base_url');
        $orders = [];
        $meta = null;
        $summary = [
            'total_omzet' => 0,
            'total_transaksi' => 0,
            'transaksi_selesai' => 0,
            'transaksi_proses' => 0,
            'transaksi_dibatalkan' => 0,
        ];

        $queryParams = array_filter([
            'page' => $request->query('page', 1),
            'search' => $request->query('search'),
            'date' => $request->query('date'),
            'month' => $request->query('month'),
            'year' => $request->query('year'),
        ], fn ($value) => $value !== null && $value !== '');

        try {
            $response = Http::get($baseUrl.'/api/service-orders', $queryParams);

            if ($response->successful()) {
                $json = $response->json();
                $orders = $json['data'] ?? [];
                $meta = $json['meta'] ?? null;
                $summary = array_merge($summary, $json['summary'] ?? []);
            }
        } catch (\Exception $e) {
        }

        return view('service-orders.report', compact('orders', 'meta', 'summary'));
    }

    public function batalkan(string $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('service-orders.index')
                ->with('error', 'Hanya Admin yang berwenang membatalkan transaksi.');
        }

        $order = ServiceOrder::with('items.sparepart')->findOrFail($id);

        if (!in_array($order->status, ['diterima', 'dikerjakan'])) {
            return redirect()->route('service-orders.index')
                ->with('error', 'Transaksi yang sudah selesai, diambil, atau dibatalkan tidak dapat dibatalkan.');
        }

        foreach ($order->items as $item) {
            if ($item->sparepart) {
                $item->sparepart->update([
                    'stok' => (int) $item->sparepart->stok + (int) $item->qty,
                ]);
            }
        }

        $order->update(['status' => 'dibatalkan']);

        return redirect()->route('service-orders.index')
            ->with('success', "Transaksi {$order->kode_servis} berhasil dibatalkan dan stok sparepart telah dikembalikan.");
    }

    public function tandaiDiambil(string $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('service-orders.index')
                ->with('error', 'Hanya Admin yang berwenang menyerahkan perangkat dan menandai pesanan diambil.');
        }

        $order = ServiceOrder::findOrFail($id);

        if ($order->status !== 'selesai') {
            return redirect()->route('service-orders.index')
                ->with('error', 'Hanya pesanan berstatus Selesai yang dapat ditandai sudah diambil.');
        }

        $order->update([
            'status' => 'diambil',
            'tanggal_diambil' => now()->toDateString(),
        ]);

        return redirect()->route('service-orders.index')
            ->with('success', "Perangkat untuk transaksi {$order->kode_servis} telah diserahkan ke pelanggan.");
    }
}