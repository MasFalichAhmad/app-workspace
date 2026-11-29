<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\Sparepart;

class StatsController extends Controller
{
    public function index()
    {
        return response()->json([
            'servis_aktif' => ServiceOrder::whereIn('status', ['diterima', 'dikerjakan'])->count(),
            'total_pelanggan' => Customer::count(),
            'stok_menipis' => Sparepart::where('stok', '<=', 5)->count(),
            'total_omzet' => (int) ServiceOrder::whereIn('status', ['selesai', 'diambil'])->sum('total_biaya'),
            'diterima' => ServiceOrder::where('status', 'diterima')->count(),
            'dikerjakan' => ServiceOrder::where('status', 'dikerjakan')->count(),
            'siap_diambil' => ServiceOrder::where('status', 'selesai')->count(),
            'diambil_hari_ini' => ServiceOrder::where('status', 'diambil')
                ->where('tanggal_selesai', now()->toDateString())
                ->count(),
        ]);
    }
}