@extends('layout.main')

@section('tittle', 'Tambah Merchandise')

@section('content')
<div class="container mx-auto px-6 py-8 mt-24">
    <div class="max-w-2xl mx-auto bg-white text-black rounded-lg shadow-md border border-black p-6">
        <h1 class="text-2xl font-bold mb-6 text-center">Tambah Merchandise</h1>

        <!-- Form -->
        <form action="{{ route('merchandise.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Nama Produk -->
            <div>
                <label for="name" class="block font-semibold mb-2">Nama Produk</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                    class="w-full border border-black rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black"
                    required>
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga -->
            <div>
                <label for="price" class="block font-semibold mb-2">Harga</label>
                <input type="number" name="price" id="price" step="0.01" value="{{ old('price') }}"
                    class="w-full border border-black rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black"
                    required>
                @error('price')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block font-semibold mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full border border-black rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Gambar -->
            <div>
                <label for="image_merch" class="block font-semibold mb-2">Upload Gambar</label>
                <input type="file" name="image_merch" id="image_merch"
                    class="w-full border border-black rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black">
                @error('image_merch')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('merchandise.index') }}"
                   class="border border-black px-6 py-2 rounded-md hover:bg-black hover:text-white transition">
                    Batal
                </a>
                <button type="submit"
                        class="border border-black px-6 py-2 rounded-md bg-black text-white hover:bg-white hover:text-black transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
