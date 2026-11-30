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

class ServiceOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = ServiceOrder::with(['customer', 'user', 'serviceType', 'items.sparepart'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('service-orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('nama')->get();
        $serviceTypes = ServiceType::orderBy('nama_layanan')->get();
        $spareparts = Sparepart::where('stok', '>', 0)->orderBy('nama_part')->get();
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

            if ($part->stok < $qty) {
                return back()->withInput()
                    ->withErrors(['sparepart_ids' => "Stok {$part->nama_part} tidak mencukupi (tersisa {$part->stok})."]);
            }

            $subtotal = $part->harga * $qty;
            $totalSparepart += $subtotal;
            $itemsToInsert[] = [
                'part' => $part,
                'qty' => $qty,
                'harga_satuan' => $part->harga,
                'subtotal' => $subtotal,
            ];
        }
        //save header transaksi
        $biayaJasa = (int) $serviceType->biaya_jasa;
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
            'total_biaya' => $biayaJasa + $totalSparepart,
            'status'  => $initialStatus,
            'urgensi' => (int) $validated['urgensi'],
            'ketersediaan_part' => (int) $validated['ketersediaan_part'],
        ]);

        foreach ($itemsToInsert as $row) {
            $order->items()->create([
                'sparepart_id' => $row['part']->id,
                'qty' => $row['qty'],
                'harga_satuan' => $row['harga_satuan'],
                'subtotal' => $row['subtotal'],
            ]);

            $row['part']->decrement('stok', $row['qty']);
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

        if ($order->status === 'dibatalkan') {
            return redirect()->route('service-orders.index')
                ->with('error', 'Transaksi yang sudah dibatalkan tidak dapat diubah.');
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

        if ($order->status === 'dibatalkan') {
            return redirect()->route('service-orders.index')
                ->with('error', 'Transaksi yang sudah dibatalkan tidak dapat diubah.');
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
            'urgensi' => 'required|integer|in:1,3,5',
            'ketersediaan_part' => 'required|integer|in:1,3,5',
        ]);

        $data = [
            'status' => $validated['status'],
            'estimasi_selesai' => $validated['estimasi_selesai'],
            'urgensi' => (int) $validated['urgensi'],
            'ketersediaan_part' => (int) $validated['ketersediaan_part'],
        ];

        if ($isAdmin) {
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
                $item->sparepart->increment('stok', $item->qty);
            }
        }

        $order->items()->delete();
        $order->delete();

        return redirect()->route('service-orders.index')
            ->with('success', 'Transaksi dihapus dan stok sparepart telah dikembalikan.');
    }

    public function report(Request $request)
    {
        $body = ['data' => [], 'meta' => null];

        try {
            $response = Http::get(config('services.internal_api.base_url').'/api/service-orders', [
                'page' => $request->query('page', 1),
            ]);
            if ($response->successful()) {
                $body = $response->json();
            }
        } catch (ConnectionException $e) {

        }

        return view('service-orders.report', [
            'orders' => $body['data'] ?? [],
            'meta' => $body['meta'] ?? null,
        ]);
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
                $item->sparepart->increment('stok', $item->qty);
            }
        }

        $order->update(['status' => 'dibatalkan']);

        return redirect()->route('service-orders.index')
            ->with('success', "Transaksi {$order->kode_servis} berhasil dibatalkan dan stok sparepart telah dikembalikan.");
    }
}
