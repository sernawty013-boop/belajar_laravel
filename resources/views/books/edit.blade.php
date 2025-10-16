@extends('layouts.main')

@section('title', 'Ubah Buku')

@section('content')
<div class="w-full max-w-md p-8 bg-white rounded-lg shadow-md mx-auto mt-10">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Ubah Buku</h2>

    <form action="{{ route('books.update', $book->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-700 font-medium mb-2">Judul</label>
            <input type="text" name="judul" value="{{ old('judul', $book->judul) }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-gray-500" required>
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-2">Penulis</label>
            <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-gray-500" required>
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-2">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-gray-500" required>
        </div>

        <button type="submit" class="w-full bg-gray-800 text-white py-2 px-4 rounded-md hover:bg-gray-700 transition duration-200">
            Ubah Buku
        </button>
    </form>

    <p class="text-center text-sm text-gray-500 mt-8">
        Dibuat dengan ❤️ menggunakan <span class="font-semibold">Laravel</span> & <span class="font-semibold">Tailwind CSS</span>
    </p>
</div>
@endsection
