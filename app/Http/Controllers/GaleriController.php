<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 

class GaleriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galeris = Galeri::all();
        return view('galeri.index', compact('galeris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('galeri.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title_galeri' => 'required|string|max:255',
            'image_dokumentasi' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $path = $request->file('image_dokumentasi')->store('images/galeri', 'public');

        Galeri::create([
            'title_galeri' => $validatedData['title_galeri'],
            'image_dokumentasi' => $path,
        ]);

        return redirect()->route('galeri.index')->with('success', 'Galeri berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Galeri $galeri)
    {
        return view('galeri.show', compact('galeri'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Galeri $galeri)
    {
        return view('galeri.edit', compact('galeri'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Galeri $galeri)
    {
        $validatedData = $request->validate([
            'title_galeri' => 'required|string|max:255',
            'image_dokumentasi' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image_dokumentasi')) {
            if ($galeri->image_dokumentasi) {
                Storage::disk('public')->delete($galeri->image_dokumentasi);
            }
            
            $path = $request->file('image_dokumentasi')->store('images/galeri', 'public');
            $validatedData['image_dokumentasi'] = $path;
        }

        $galeri->update($validatedData);

        return redirect()->route('galeri.show', $galeri->id)->with('success', 'Galeri berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Galeri $galeri)
{
    if ($galeri->image_dokumentasi) {
        Storage::disk('public')->delete($galeri->image_dokumentasi);
    }
    $galeri->delete();
    return redirect()->route('galeri.index')->with('success', 'Galeri berhasil dihapus.');
}
}