<?php

namespace App\Http\Controllers;

use App\Models\Merchandise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MerchandiseController extends Controller
{
    public function index()
    {
        $merchandise = Merchandise::all();
        return view('merchandise.index', compact('merchandise'));
    }

    public function create()
    {
        return view('merchandise.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image_merch' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image_merch')) {
            $validated['image_merch'] = $request->file('image_merch')->store('merchandise', 'public');
        }

        Merchandise::create($validated);

        return redirect()->route('merchandise.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function show(Merchandise $merchandise)
    {
        return view('merchandise.show', compact('merchandise'));
    }

    public function edit(Merchandise $merchandise)
    {
        return view('merchandise.edit', compact('merchandise'));
    }

    public function update(Request $request, Merchandise $merchandise)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image_merch' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image_merch')) {
            // hapus gambar lama
            if ($merchandise->image_merch && Storage::disk('public')->exists($merchandise->image_merch)) {
                Storage::disk('public')->delete($merchandise->image_merch);
            }
            $validated['image_merch'] = $request->file('image_merch')->store('merchandise', 'public');
        }

        $merchandise->update($validated);

        return redirect()->route('merchandise.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy(Merchandise $merchandise)
    {
        if ($merchandise->image_merch && Storage::disk('public')->exists($merchandise->image_merch)) {
            Storage::disk('public')->delete($merchandise->image_merch);
        }

        $merchandise->delete();

        return redirect()->route('merchandise.index')->with('success', 'Produk berhasil dihapus');
    }
}
