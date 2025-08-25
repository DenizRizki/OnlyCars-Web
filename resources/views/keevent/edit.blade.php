@extends('layout.main')

@section('tittle', 'Edit Event')

@section('content')
<div class="container mx-auto px-6 py-8 mt-24">
    <h1 class="text-3xl font-bold mb-6 text-center">Edit Event</h1>

    <!-- Form Edit Event -->
    <form action="{{ route('events.update', $event->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Judul Event -->
        <div>
            <label class="block mb-2 font-semibold">Judul Event</label>
            <input type="text" name="title_event"
                value="{{ old('title_event', $event->title_event) }}"
                placeholder="Masukkan Judul Event"
                class="w-full border rounded p-2 focus:ring focus:ring-blue-300">
        </div>

        <!-- Tanggal Event -->
        <div>
            <label class="block mb-2 font-semibold">Tanggal Event</label>
            <input type="date" name="date_event"
                value="{{ old('date_event', $event->date_event) }}"
                class="w-full border rounded p-2 focus:ring focus:ring-blue-300">
        </div>

        <!-- Lokasi Event -->
        <div>
            <label class="block mb-2 font-semibold">Lokasi Event</label>
            <input type="text" name="location_event"
                value="{{ old('location_event', $event->location_event) }}"
                placeholder="Masukkan Lokasi Event"
                class="w-full border rounded p-2 focus:ring focus:ring-blue-300">
        </div>

        <!-- Deskripsi Event -->
        <div>
            <label class="block mb-2 font-semibold">Deskripsi Event</label>
            <textarea name="description_event" rows="4"
                placeholder="Masukkan Deskripsi Event"
                class="w-full border rounded p-2 focus:ring focus:ring-blue-300">{{ old('description_event', $event->description_event) }}</textarea>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end space-x-4">
            <a href="{{ route('events.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
               Batal
            </a>
            <button type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
