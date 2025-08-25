@extends('layout.main')

@section('tittle', 'Edit Merchandise')

@section('content')
<div class="container mx-auto px-6 py-12 mt-24">
    <div class="max-w-2xl mx-auto bg-black text-white rounded-lg shadow-lg p-6 border border-gray-500">
        <h1 class="text-2xl font-bold mb-6">Edit Merchandise</h1>

        <form action="{{ route('merchandise.update', $merchandise->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div class="mb-4">
                <label for="name" class="block text-gray-300">Nama Merchandise</label>
                <input type="text" name="name" id="name" value="{{ old('name', $merchandise->name) }}"
                       class="w-full px-4 py-2 bg-gray-800 border border-gray-600 rounded-md text-white focus:ring focus:ring-yellow-500">
            </div>

            <!-- Harga -->
            <div class="mb-4">
                <label for="price" class="block text-gray-300">Harga</label>
                <input type="number" name="price" id="price" value="{{ old('price', $merchandise->price) }}"
                       class="w-full px-4 py-2 bg-gray-800 border border-gray-600 rounded-md text-white focus:ring focus:ring-yellow-500">
            </div>

            <!-- Deskripsi -->
            <div class="mb-4">
                <label for="description" class="block text-gray-300">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                          class="w-full px-4 py-2 bg-gray-800 border border-gray-600 rounded-md text-white focus:ring focus:ring-yellow-500">{{ old('description', $merchandise->description) }}</textarea>
            </div>

            <!-- Gambar -->
            <div class="mb-4">
                <label for="image_merch" class="block text-gray-300">Gambar Merchandise</label>
                <input type="file" name="image_merch" id="image_merch"
                       class="w-full px-4 py-2 bg-gray-800 border border-gray-600 rounded-md text-white focus:ring focus:ring-yellow-500">

                @if($merchandise->image_merch)
                    <p class="mt-2 text-sm text-gray-400">Gambar saat ini:</p>
                    <img src="{{ asset('storage/' . $merchandise->image_merch) }}" 
                         alt="{{ $merchandise->name }}" 
                         class="w-40 mt-2 rounded-md border border-gray-600">
                @endif
            </div>

            <!-- Tombol -->
            <div class="flex justify-between mt-6">
                <a href="{{ route('merchandise.index') }}" 
                   class="px-4 py-2 bg-gray-700 rounded-md hover:bg-gray-600 transition">
                    Kembali
                </a>
                <button type="submit" 
                        class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-gray-800 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
