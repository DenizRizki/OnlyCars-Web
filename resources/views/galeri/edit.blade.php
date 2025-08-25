@extends('layout.main')

@section('title', 'Edit Galeri')

@section('content')
<div class="container mx-auto px-6 py-8 mt-24">
    <h1 class="text-3xl font-bold mb-6 text-center text-white">Edit Galeri</h1>

    <form action="{{ route('galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data" 
        class="max-w-2xl mx-auto bg-white/10 backdrop-blur-md shadow-lg rounded-xl p-8 space-y-6">
        @csrf
        @method('PUT') <div>
            <label class="block font-semibold mb-2 text-white">Judul Galeri</label>
            <input type="text" name="title_galeri" 
                class="w-full border border-gray-600 bg-white/20 text-white rounded-md px-4 py-2 focus:ring focus:ring-blue-400 @error('title_galeri') border-red-500 @enderror" 
                value="{{ old('title_galeri', $galeri->title_galeri) }}">
            @error('title_galeri')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2 text-white">Gambar Saat Ini</label>
            <img src="{{ asset('storage/' . $galeri->image_dokumentasi) }}" alt="{{ $galeri->title_galeri }}" class="w-64 rounded-md shadow-md">
        </div>

        <div>
            <label class="block font-semibold mb-2 text-white">Ganti Gambar</label>
            <input type="file" name="image_dokumentasi" 
                class="w-full border border-gray-600 bg-white/20 text-white rounded-md px-4 py-2 @error('image_dokumentasi') border-red-500 @enderror" 
                accept="image/*">
            @error('image_dokumentasi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <a href="{{ route('galeri.show', $galeri->id) }}" 
                class="bg-gray-500 text-white px-4 py-2 rounded-md mr-2 hover:bg-gray-600">Batal</a>
            <button type="submit" 
                class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 shadow-md">Perbarui</button>
        </div>
    </form>
</div>
@endsection