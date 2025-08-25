@extends('layout.main')

@section('tittle', 'Ubah Gambar Event')

@section('content')
<div class="container mx-auto px-6 py-8 mt-24">
    <div class="bg-black text-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-6">Ubah Gambar Event</h1>

        <!-- Gambar lama -->
        @if($event->event_image)
            <div class="mb-6">
                <p class="mb-2">Gambar Sekarang:</p>
                <img src="{{ asset('storage/' . $event->event_image) }}" 
                     alt="{{ $event->title_event }}" 
                     class="w-full max-h-[300px] object-cover rounded-md">
            </div>
        @endif

        <!-- Form upload gambar baru -->
        <form action="{{ route('events.updateImage', $event->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="event_image" class="block mb-2">Pilih Gambar Baru</label>
                <input type="file" name="event_image" id="event_image" 
                       class="block w-full text-white border border-gray-400 rounded-md p-2">
                @error('event_image')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" 
                        class="border border-white px-6 py-3 text-lg hover:bg-white hover:text-black transition rounded-md">
                    Simpan Gambar
                </button>

                <a href="{{ route('events.show', $event->id) }}" 
                   class="border border-white px-6 py-3 text-lg hover:bg-gray-700 transition rounded-md">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
