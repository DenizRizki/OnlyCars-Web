@extends('layout.main') 

@section('tittle', 'Galeri')

@section('content')
<div class="container mx-auto px-4 py-8 mt-20">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-semibold">Galeri</h1>
        <a href="{{ route('galeri.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-gray-800 transition">
            + Tambah
        </a>
    </div>

    <!-- Grid 3 kolom -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($galeris as $galeri)
            <div class="bg-black border border-white rounded-lg shadow-md overflow-hidden transform transition-transform duration-300 hover:scale-105">
                <a href="{{ route('galeri.show', $galeri->id) }}">
                    <img src="{{ asset('storage/' . $galeri->image_dokumentasi) }}" alt="{{ $galeri->title_galeri }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h2 class="text-lg font-semibold text-center text-white">{{ $galeri->title_galeri }}</h2>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
