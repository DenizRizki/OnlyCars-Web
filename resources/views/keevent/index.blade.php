@extends('layout.main')

@section('tittle', 'Event Kami')

@section('content')
<div class="container mx-auto px-6 py-8 mt-24"> {{-- tambahkan mt-24 atau pt-24 --}}
    <!-- Tombol Tambah Event -->
    <div class="flex justify-end mb-6">
        <a href="{{ route('events.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-gray-800 transition">
           + Tambah Event
        </a>
    </div>

    <!-- Looping data event -->
    @foreach($events as $event)
        <div class="flex flex-col md:flex-row items-center bg-black text-white mb-8 rounded-lg overflow-hidden shadow-lg">
            
            <!-- Gambar Event -->
            <div class="md:w-1/2 w-full">
                <img src="{{ asset('storage/' . $event->event_image) }}" 
                     alt="{{ $event->title_event }}" 
                     class="w-full h-[300px] object-cover">
            </div>

            <!-- Detail Event -->
            <div class="md:w-1/2 w-full p-6">
                <h2 class="text-3xl font-bold mb-2 uppercase">{{ $event->title_event }}</h2>
                <p class="text-sm text-gray-400 mb-4">
                    {{ \Carbon\Carbon::parse($event->date_event)->format('d F Y') }}
                </p>
                <p class="mb-4">{{ $event->description_event }}</p>

                  <p class="text-sm text-gray-400 mb-4">
        📍 {{ $event->location_event }}
    </p>
    
                <a href="{{ route('events.show', $event->id) }}" 
                   class="border border-white px-4 py-2 hover:bg-white hover:text-black transition">
                    Lihat
                </a>
            </div>
        </div>
    @endforeach

</div>
@endsection
