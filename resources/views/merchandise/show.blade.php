@extends('layout.main')

@section('tittle', 'Detail Merchandise')

@section('content')
<div class="container mx-auto px-6 py-12 mt-24 text-center">

    <!-- Tombol Edit & Hapus di pojok kanan atas -->
    <div class="fixed top-20 right-6 z-50 flex gap-2">
        <!-- Edit -->
        <a href="{{ route('merchandise.edit', $merchandise->id) }}"
           class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition">
            Edit Data
        </a>

        <!-- Hapus -->
        <form action="{{ route('merchandise.destroy', $merchandise->id) }}" method="POST" 
              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="px-4 py-2 bg-red-600 text-white font-semibold rounded-md hover:bg-red-500 transition">
                Hapus
            </button>
        </form>
    </div>

    <!-- Card Detail -->
    <div class="max-w-3xl mx-auto bg-black text-white rounded-lg shadow-lg border border-gray-500 overflow-hidden bg-gray-900">
        <!-- Gambar Produk -->
        <img src="{{ asset('storage/' . $merchandise->image_merch) }}" 
             alt="{{ $merchandise->name }}" 
             class="w-full h-96 object-cover">

        <!-- Detail Produk -->
        <div class="p-6">
            <h1 class="text-3xl font-bold uppercase text-blue-500">{{ $merchandise->name }}</h1>
            <p class="text-gray-300 mt-4">{{ $merchandise->description }}</p>
            <p class="text-2xl font-semibold mt-4 text-green-400">
                Rp {{ number_format($merchandise->price, 0, ',', '.') }}
            </p>

            <div class="flex justify-between mt-6">
                <a href="{{ route('merchandise.index') }}" 
                   class="px-4 py-2 bg-gray-700 rounded-md hover:bg-gray-600 transition">
                    Kembali
                </a>
                <a href="#" 
                   class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition">
                    Beli Sekarang
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
