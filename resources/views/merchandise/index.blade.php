@extends('layout.main')

@section('tittle', 'Merchandise')

@section('content')
<div class="container mx-auto px-6 py-8 mt-24">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold rounded-lg px-2 py-2">Merchandise</h1>
        <a href="{{ route('merchandise.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-gray-800 transition">
            + Tambah Produk
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($merchandise as $item)
            <div class=" bg-gray-900 text-white rounded-lg shadow-lg overflow-hidden border border-gray-900">
                <img src="{{ asset('storage/' . $item->image_merch) }}" 
                     alt="{{ $item->name }}" 
                     class="w-full h-64 object-cover">
                
                <div class="p-4 text-center">
                    <h2 class="text-xl font-extrabold uppercase text-blue-500">{{ $item->name }}</h2>
                    <p class="text-gray-300 mt-2">{{ $item->description }}</p>
                    <p class="text-lg font-semibold mt-2 text-green-400">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    
                    <a href="{{ route('merchandise.show', $item->id) }}" 
                       class="inline-block mt-3 px-4 py-2 bg-gray-700 text-white rounded-md hover:bg-gray-600 transition">
                        Detail
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
