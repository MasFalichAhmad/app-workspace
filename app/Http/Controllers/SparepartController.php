<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSparepartRequest;
use App\Models\Sparepart;

class SparepartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $spareparts = Sparepart::orderBy('kode_part')->paginate(10);

        return view('spareparts.index', compact('spareparts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('spareparts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSparepartRequest $request)
    {
        $validated = $request->validated();

        foreach (['harga', 'harga_satuan', 'stok', 'stok_minimum', 'stok_min'] as $field) {
            if (isset($validated[$field])) {
                $validated[$field] = (int) $validated[$field];
            }
        }

        Sparepart::create($validated);

        return redirect()->route('spareparts.index')
            ->with('success', 'Sparepart baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('spareparts.edit', $id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);

        return view('spareparts.edit', compact('sparepart'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreSparepartRequest $request, string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        $validated = $request->validated();

        foreach (['harga', 'harga_satuan', 'stok', 'stok_minimum', 'stok_min'] as $field) {
            if (isset($validated[$field])) {
                $validated[$field] = (int) $validated[$field];
            }
        }

        $sparepart->update($validated);

        return redirect()->route('spareparts.index')
            ->with('success', 'Data sparepart berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Sparepart::findOrFail($id)->delete();

        return redirect()->route('spareparts.index')
            ->with('success', 'Sparepart berhasil dihapus.');
    }
}