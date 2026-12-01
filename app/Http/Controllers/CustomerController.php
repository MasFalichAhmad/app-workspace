<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use MongoDB\BSON\Regex;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $regex = new Regex(preg_quote(trim($request->search)), 'i');
            $query->where(function ($q) use ($regex) {
                $q->where('nama', '=', $regex)
                    ->orWhere('no_hp', '=', $regex)
                    ->orWhere('email', '=', $regex)
                    ->orWhere('alamat', '=', $regex);
            });
        }

        $customers = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'no_hp' => 'required|string|max:30',
            'email' => 'nullable|email|max:150',
            'alamat' => 'nullable|string|max:255',
        ], [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('customers.edit', $id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'no_hp' => 'required|string|max:30',
            'email' => 'nullable|email|max:150',
            'alamat' => 'nullable|string|max:255',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Customer::findOrFail($id)->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
