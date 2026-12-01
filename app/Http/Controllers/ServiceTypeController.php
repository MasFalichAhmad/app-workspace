<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;
use MongoDB\BSON\Regex;

class ServiceTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ServiceType::query();

        if ($request->filled('search')) {
            $regex = new Regex(preg_quote(trim($request->search)), 'i');
            $query->where(function ($q) use ($regex) {
                $q->where('nama_layanan', '=', $regex)
                    ->orWhere('deskripsi', '=', $regex);
            });
        }

        $serviceTypes = $query->orderBy('nama_layanan')->paginate(10)->withQueryString();

        return view('service-types.index', compact('serviceTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('service-types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:150',
            'biaya_jasa' => 'required|integer|min:0',
            'estimasi_hari' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string|max:255',
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'biaya_jasa.required' => 'Biaya jasa wajib diisi.',
            'estimasi_hari.required' => 'Estimasi hari wajib diisi.',
        ]);

        ServiceType::create($validated);

        return redirect()->route('service-types.index')
            ->with('success', 'Jenis layanan baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $serviceType = ServiceType::findOrFail($id);

        return view('service-types.edit', compact('serviceType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $serviceType = ServiceType::findOrFail($id);

        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:150',
            'biaya_jasa' => 'required|integer|min:0',
            'estimasi_hari' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        $serviceType->update($validated);

        return redirect()->route('service-types.index')
            ->with('success', 'Jenis layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ServiceType::findOrFail($id)->delete();

        return redirect()->route('service-types.index')
            ->with('success', 'Jenis layanan berhasil dihapus.');
    }
}
