<?php

namespace App\Http\Controllers;

use App\Models\Electronic;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ElectronicController extends Controller
{
    /**
     * Display a listing of electronics.
     * Manager & Staff: boleh akses
     */
    public function index(Request $request): View
    {
        $query = Electronic::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        $electronics = $query->latest()->paginate(10)->withQueryString();

        return view('electronics.index', compact('electronics'));
    }

    /**
     * Show the form for creating a new electronic.
     * Manager only
     */
    public function create(): View
    {
        abort_if(!auth()->user()->can('electronics.create'), 403);

        return view('electronics.create');
    }

    /**
     * Store a newly created electronic.
     * Manager only
     */
    public function store(Request $request): RedirectResponse
    {
        abort_if(!auth()->user()->can('electronics.create'), 403);

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'brand'       => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
        ]);

        Electronic::create($validated);

        return redirect()->route('electronics.index')
            ->with('success', 'Barang elektronik berhasil ditambahkan!');
    }

    /**
     * Display the specified electronic.
     * Manager & Staff: boleh akses
     */
    public function show(Electronic $electronic): View
    {
        abort_if(!auth()->user()->can('electronics.view'), 403);

        return view('electronics.show', compact('electronic'));
    }

    /**
     * Show the form for editing.
     * Manager: semua field | Staff: stok saja
     */
    public function edit(Electronic $electronic): View
    {
        abort_if(!auth()->user()->can('electronics.update') &&
                 !auth()->user()->can('electronics.updateStok'), 403);

        return view('electronics.edit', compact('electronic'));
    }

    /**
     * Update the specified electronic.
     * Manager: semua field | Staff: stok saja
     */
    public function update(Request $request, Electronic $electronic): RedirectResponse
    {
        abort_if(!auth()->user()->can('electronics.update') &&
                 !auth()->user()->can('electronics.updateStok'), 403);

        if (auth()->user()->can('electronics.update')) {
            // Manager: update semua field
            $validated = $request->validate([
                'nama_barang' => 'required|string|max:255',
                'brand'       => 'required|string|max:255',
                'stok'        => 'required|integer|min:0',
                'harga'       => 'required|numeric|min:0',
            ]);
            $electronic->update($validated);
        } else {
            // Staff: hanya update stok
            $validated = $request->validate([
                'stok' => 'required|integer|min:0',
            ]);
            $electronic->update(['stok' => $validated['stok']]);
        }

        return redirect()->route('electronics.index')
            ->with('success', 'Data elektronik berhasil diperbarui!');
    }

    /**
     * Remove the specified electronic.
     * Manager only
     */
    public function destroy(Electronic $electronic): RedirectResponse
    {
        abort_if(!auth()->user()->can('electronics.delete'), 403);

        $electronic->delete();

        return redirect()->route('electronics.index')
            ->with('success', 'Barang elektronik berhasil dihapus!');
    }
}