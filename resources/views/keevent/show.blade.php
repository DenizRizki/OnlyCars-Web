@extends('layout.main')

@section('tittle', 'Detail Event')

@section('content')
<div class="container mx-auto px-6 py-8 mt-24">
    <!-- Detail Event -->
    <div class="bg-black text-white rounded-lg shadow-lg overflow-hidden">
        <!-- Gambar Event -->
        @if($event->event_image)
            <img src="{{ asset('storage/' . $event->event_image) }}" 
                 alt="{{ $event->title_event }}" 
                 class="w-full h-[400px] object-cover">
        @endif

        <!-- Konten Event -->
        <div class="p-6">
            <h1 class="text-4xl font-bold mb-4 uppercase">{{ $event->title_event }}</h1>
            <p class="text-gray-400 mb-2">
                {{ \Carbon\Carbon::parse($event->date_event)->format('d F Y') }}
            </p>
            <p class="text-lg mb-6">{{ $event->description_event }}</p>

            <!-- Tombol Aksi -->
            <div class="flex gap-4">
                <a href="{{ route('events.edit', $event->id) }}" 
                   class="border border-white px-6 py-3 text-lg hover:bg-white hover:text-black transition rounded-md">
                    Edit Data
                </a>

                <a href="{{ route('events.editImage', $event->id) }}" 
                   class="border border-white px-6 py-3 text-lg hover:bg-white hover:text-black transition rounded-md">
                    Ubah Gambar
                </a>

                <form action="{{ route('events.destroy', $event->id) }}" method="POST" 
                      onsubmit="return confirm('Yakin ingin menghapus event ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="border border-white px-6 py-3 text-lg hover:bg-red-600 hover:border-red-600 transition rounded-md">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
