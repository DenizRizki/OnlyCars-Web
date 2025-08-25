@extends('layout.main')

@section('tittle', $galeri->title_galeri)

@section('content')
<div class="container mx-auto px-6 py-8 mt-24">
    <div class="max-w-3xl mx-auto rounded-lg shadow-md p-6 border border-white">
        <h1 class="text-3xl font-bold text-center mb-4 text-white">{{ $galeri->title_galeri }}</h1>

        <img src="{{ asset('storage/' . $galeri->image_dokumentasi) }}" alt="{{ $galeri->title_galeri }}" class="w-full h-auto rounded-lg shadow-lg mb-6">
        
        <div class="flex justify-center space-x-4">
            <a href="{{ route('galeri.edit', $galeri->id) }}" class="border border-white px-6 py-3 text-lg hover:bg-white hover:text-black transition rounded-md">
                Edit
            </a>
            
            <form action="{{ route('galeri.destroy', $galeri->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus galeri ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="border border-white px-6 py-3 text-lg hover:bg-red-600 hover:border-red-600 transition rounded-md">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection