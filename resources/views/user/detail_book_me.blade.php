@extends('app.app_after')

@section('title', 'Detail Buku')

@section('content')

<div class="p-6 bg-slate-100 min-h-screen">

    <div class="max-w-4xl mx-auto bg-white shadow rounded-2xl overflow-hidden border border-slate-200">

        <!-- Foto Buku -->
        <img src="{{ $book->gambar ? asset('storage/' . $book->gambar) : 'https://via.placeholder.com/500x600' }}" 
             class="w-full h-72 md:h-[420px] object-cover">

        <div class="p-6 space-y-6">

            <!-- Judul & Penulis -->
            <div>
                <h1 class="text-3xl font-bold text-slate-900">{{ $book->judul }}</h1>
                <p class="text-slate-600 mt-1">Penulis: {{ $book->penulis }}</p>
            </div>

            <!-- Kondisi & Status -->
            <div class="flex gap-2 flex-wrap">
                <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                    Kondisi: {{ $book->kondisi }}
                </span>

                <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                    Status: {{ $book->status }}
                </span>
            </div>

            <!-- Informasi Buku -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="p-4 border rounded-xl bg-slate-50">
                    <h2 class="text-sm font-semibold text-slate-700">Judul Buku</h2>
                    <p class="text-slate-600">{{ $book->judul }}</p>
                </div>

                <div class="p-4 border rounded-xl bg-slate-50">
                    <h2 class="text-sm font-semibold text-slate-700">Penulis</h2>
                    <p class="text-slate-600">{{ $book->penulis }}</p>
                </div>

                <div class="p-4 border rounded-xl bg-slate-50">
                    <h2 class="text-sm font-semibold text-slate-700">Kategori</h2>
                    <p class="text-slate-600">{{ $book->kategori }}</p>
                </div>

                <div class="p-4 border rounded-xl bg-slate-50">
                    <h2 class="text-sm font-semibold text-slate-700">Kondisi Buku</h2>
                    <p class="text-slate-600">{{ $book->kondisi }}</p>
                </div>

                <div class="p-4 border rounded-xl bg-slate-50">
                    <h2 class="text-sm font-semibold text-slate-700">Jumlah</h2>
                    <p class="text-slate-600">{{ $book->jumlah }}</p>
                </div>

                <div class="p-4 border rounded-xl bg-slate-50">
                    <h2 class="text-sm font-semibold text-slate-700">Jenis Transaksi</h2>
                    <p class="text-slate-600">{{ $book->tipe }}</p>
                </div>

            </div>

            <!-- Deskripsi -->
            <div>
                <h2 class="text-lg font-semibold text-slate-800 mb-1">Deskripsi</h2>
                <p class="text-slate-600 leading-relaxed text-sm">
                    {{ $book->deskripsi }}
                </p>
            </div>

            <!-- Tombol -->
            <div class="mt-8 flex flex-wrap gap-3 justify-between">

                <a href="{{ route('library') }}"
                   class="px-5 py-2 rounded-lg bg-slate-200 text-slate-800 text-sm hover:bg-slate-300 transition">
                    ← Kembali
                </a>

                <a href="{{ route('edit_book_me', $book->id) }}"
                   class="px-5 py-2 rounded-lg bg-yellow-500 text-white text-sm hover:bg-yellow-600 transition">
                    Edit Buku
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
