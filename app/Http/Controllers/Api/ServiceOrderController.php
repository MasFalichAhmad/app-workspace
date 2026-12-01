<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceOrderResource;
use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\Regex;
use MongoDB\Laravel\Eloquent\SoftDeletes as MongoSoftDeletes;

class ServiceOrderController extends Controller
{
    public function index(Request $request)
    {
        $summaryRows = $this->buildFilteredQuery($request)->get();

        $totalOmzet = 0;
        $transaksiSelesai = 0;
        $transaksiProses = 0;
        $transaksiDibatalkan = 0;

        foreach ($summaryRows as $row) {
            $status = strtolower(trim((string) ($row->status ?? '')));
            $biaya = (int) ($row->total_biaya ?? 0);
            if ($biaya === 0) {
                $biaya = (int) ($row->biaya_jasa ?? 0)
                    + (int) ($row->total_sparepart ?? 0)
                    + (int) ($row->biaya_prioritas ?? 0);
            }

            if (in_array($status, ['selesai', 'diambil'], true)) {
                $totalOmzet += $biaya;
                $transaksiSelesai++;
            } elseif ($status === 'dibatalkan') {
                $transaksiDibatalkan++;
            } else {
                $transaksiProses++;
            }
        }

        $summary = [
            'total_omzet' => $totalOmzet,
            'total_transaksi' => $summaryRows->count(),
            'transaksi_selesai' => $transaksiSelesai,
            'transaksi_proses' => $transaksiProses,
            'transaksi_dibatalkan' => $transaksiDibatalkan,
        ];

        $orders = $this->buildFilteredQuery($request)
            ->with(['customer', 'user', 'serviceType', 'items.sparepart'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return ServiceOrderResource::collection($orders)->additional([
            'summary' => $summary,
        ]);
    }

    public function tandaiSelesai(string $id)
    {
        $order = ServiceOrder::findOrFail($id);
        $order->update([
            'status' => 'selesai',
            'tanggal_selesai' => now()->toDateString(),
        ]);

        return new ServiceOrderResource($order->load(['customer', 'user', 'serviceType', 'items.sparepart']));
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = ServiceOrder::query();

        if ($request->filled('date')) {
            try {
                $date = Carbon::parse($request->date);
                $query->whereBetween('created_at', [
                    $date->copy()->startOfDay(),
                    $date->copy()->endOfDay(),
                ]);
            } catch (\Exception $e) {
            }
        } elseif ($request->filled('month') || $request->filled('year')) {
            $year = (int) ($request->input('year') ?: now()->year);

            if ($request->filled('month')) {
                $month = max(1, min(12, (int) $request->input('month')));
                $start = Carbon::create($year, $month, 1)->startOfMonth();
                $end = $start->copy()->endOfMonth();
            } else {
                $start = Carbon::create($year, 1, 1)->startOfYear();
                $end = $start->copy()->endOfYear();
            }

            $query->whereBetween('created_at', [$start, $end]);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $regex = new Regex(preg_quote($search), 'i');

            $customerIds = $this->findMatchingIds(Customer::class, 'nama', $regex);
            $userIds = $this->findMatchingIds(User::class, 'name', $regex);

            $query->where(function ($q) use ($regex, $customerIds, $userIds) {
                $q->where('kode_servis', '=', $regex)
                    ->orWhere('nama_perangkat', '=', $regex)
                    ->orWhere('status', '=', $regex);

                if (!empty($customerIds)) {
                    $q->orWhereIn('customer_id', $customerIds);
                }

                if (!empty($userIds)) {
                    $q->orWhereIn('user_id', $userIds);
                }
            });
        }

        return $query;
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
}