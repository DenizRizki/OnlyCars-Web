<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Menampilkan semua event
    public function index()
    {
        $events = Event::all(); 
        return view('keevent.index', compact('events'));
    }

    // Tampilkan form create
    public function create()
    {
        return view('keevent.create');
    }

    // Simpan event baru
   // Simpan event baru
public function store(Request $request)
{
    // Validasi input
    $validated = $request->validate([
        'title_event'      => 'required|string|max:255',
        'date_event'       => 'required|date',
        'location_event'   => 'required|string|max:255',
        'description_event'=> 'nullable|string',
        'event_image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Cek apakah ada file gambar
    $path = $request->hasFile('event_image')
        ? $request->file('event_image')->store('events', 'public')
        : null;

    // Simpan ke database
    Event::create([
        'title_event'      => $validated['title_event'],
        'date_event'       => $validated['date_event'],
        'location_event'   => $validated['location_event'],
        'description_event'=> $validated['description_event'] ?? null,
        'event_image'      => $path,
    ]);

    // Redirect ke index dengan pesan sukses
    return redirect()->route('events.index')->with('success', 'Event berhasil ditambahkan!');
}

public function edit($id)
{
    $event = Event::findOrFail($id);
    return view('keevent.edit', compact('event'));
}

public function update(Request $request, $id)
{
    $event = Event::findOrFail($id);

    $request->validate([
        'title_event' => 'required|string|max:255',
        'description_event' => 'required|string',
        'date_event' => 'required|date',
        'location_event' => 'required|string|max:255',
    ]);

    $event->update([
        'title_event' => $request->title_event,
        'description_event' => $request->description_event,
        'date_event' => $request->date_event,
        'location_event' => $request->location_event,
    ]);

    return redirect()->route('events.show', $event->id)
                     ->with('success', 'Data event berhasil diperbarui!');
}


public function editImage($id)
{
    $event = Event::findOrFail($id);
    return view('keevent.edit-image', compact('event'));
}

public function updateImage(Request $request, $id)
{
    $event = Event::findOrFail($id);

    // Validasi file gambar
    $request->validate([
        'event_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Hapus gambar lama kalau ada
    if ($event->event_image && \Storage::exists('public/' . $event->event_image)) {
        \Storage::delete('public/' . $event->event_image);
    }

    // Simpan gambar baru
    $path = $request->file('event_image')->store('event_images', 'public');

    $event->event_image = $path;
    $event->save();

    return redirect()->route('events.show', $event->id)
                     ->with('success', 'Gambar event berhasil diperbarui!');
}

public function destroy($id)
{
    $event = Event::findOrFail($id);

    // kalau ada gambar, bisa sekalian hapus
    if ($event->event_image && file_exists(public_path('images/events/' . $event->event_image))) {
        unlink(public_path('images/events/' . $event->event_image));
    }

    $event->delete();

    return redirect()->route('events.index')
                     ->with('success', 'Event berhasil dihapus!');
}


    // Detail event
    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('keevent.show', compact('event'));
    }
}


