@extends('app.app_after')

@section('title', 'Edit Buku')

@section('content')

<div class="p-6 bg-slate-100 min-h-screen">

    <div class="max-w-3xl mx-auto bg-white shadow rounded-2xl p-6 border border-slate-200">

        <h1 class="text-2xl font-bold text-slate-900 mb-6">Edit Buku</h1>

        <form action="{{ route('update_book_me', $book->id) }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul Buku</label>
                <input type="text" 
                       name="judul"
                       class="w-full px-4 py-2 border rounded-lg text-sm focus:ring focus:border-blue-400"
                       value="{{ $book->judul }}">
            </div>

            <!-- Penulis -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Penulis</label>
                <input type="text" 
                       name="penulis"
                       class="w-full px-4 py-2 border rounded-lg text-sm focus:ring focus:border-blue-400"
                       value="{{ $book->penulis }}">
            </div>

            <!-- Kondisi -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Kondisi Buku</label>
                <select name="kondisi"
                        class="w-full px-4 py-2 border rounded-lg text-sm focus:ring focus:border-blue-400">
                    <option {{ $book->kondisi == 'Baru' ? 'selected' : '' }}>Baru</option>
                    <option {{ $book->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option {{ $book->kondisi == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                    <option {{ $book->kondisi == 'Kurang Baik' ? 'selected' : '' }}>Kurang Baik</option>
                </select>
            </div>

            <!-- Status -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status"
                        class="w-full px-4 py-2 border rounded-lg text-sm focus:ring focus:border-blue-400">
                    <option {{ $book->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option {{ $book->status == 'Sedang Ditukar' ? 'selected' : '' }}>Sedang Ditukar</option>
                    <option {{ $book->status == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>

            <!-- Deskripsi -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi"
                          class="w-full px-4 py-2 border rounded-lg text-sm h-28 focus:ring focus:border-blue-400">{{ $book->deskripsi }}</textarea>
            </div>

            <!-- Foto -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-1">Foto Buku</label>
                <input type="file" name="gambar" class="w-full text-sm">
            </div>

            <!-- Tombol -->
            <div class="flex flex-wrap gap-3 justify-between">

                <a href="{{ route('library') }}"
                   class="px-5 py-2 bg-slate-200 text-slate-800 rounded-lg text-sm hover:bg-slate-300 transition">
                    ← Batal
                </a>

                <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
