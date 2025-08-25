@extends('layout.main')

@section('tittle', 'Tambah Event')

@section('content')
<div class="container mx-auto px-6 py-8 mt-24"> <!-- tambahin mt-24 -->
    <h1 class="text-3xl font-bold mb-6 text-center text-white">Tambah Event Baru</h1>

    <!-- Form -->
    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" 
          class="max-w-2xl mx-auto bg-white/10 backdrop-blur-md shadow-lg rounded-xl p-8 space-y-6">
        @csrf

        <!-- Judul Event -->
        <div>
            <label class="block font-semibold mb-2 text-white">Judul Event</label>
            <input type="text" name="title_event" 
                   class="w-full border border-gray-600 bg-white/20 text-white rounded-md px-4 py-2 focus:ring focus:ring-blue-400" 
                   required>
        </div>

        <!-- Tanggal Event -->
        <div>
            <label class="block font-semibold mb-2 text-white">Tanggal Event</label>
            <input type="date" name="date_event" 
                   class="w-full border border-gray-600 bg-white/20 text-white rounded-md px-4 py-2 focus:ring focus:ring-blue-400" 
                   required>
        </div>

        <!-- Deskripsi Event -->
        <div>
            <label class="block font-semibold mb-2 text-white">Deskripsi</label>
            <textarea name="description_event" rows="4" 
                      class="w-full border border-gray-600 bg-white/20 text-white rounded-md px-4 py-2 focus:ring focus:ring-blue-400" 
                      required></textarea>
        </div>

        <!-- Lokasi Event -->
        <div>
            <label for="location_event" class="block font-semibold mb-2 text-white">Lokasi Event</label>
            <input type="text" name="location_event" id="location_event" 
                   class="w-full border border-gray-600 bg-white/20 text-white rounded-md px-4 py-2 focus:ring focus:ring-blue-400" 
                   required>
        </div>

        <!-- Upload Gambar -->
        <div>
            <label class="block font-semibold mb-2 text-white">Gambar Event</label>
            <input type="file" name="event_image" 
                   class="w-full border border-gray-600 bg-white/20 text-white rounded-md px-4 py-2" 
                   accept="image/*" required>
        </div>

        <!-- Tombol Simpan -->
        <div class="flex justify-end">
            <a href="{{ route('events.index') }}" 
               class="bg-gray-500 text-white px-4 py-2 rounded-md mr-2 hover:bg-gray-600">Batal</a>
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 shadow-md">Simpan</button>
        </div>
    </form>
</div>
@endsection
