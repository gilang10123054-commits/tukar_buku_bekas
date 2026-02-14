@extends('app.app_before')

@section('title', 'Detail Buku')

@section('content')

<!-- HEADER -->
<section class="bg-blue-600 py-16 text-white">
  <div class="max-w-3xl mx-auto px-6 text-center">
    <h1 class="text-4xl font-bold mb-3">Detail Buku</h1>
    <p class="text-blue-100 text-lg">Informasi lengkap buku yang ingin kamu lihat 📚</p>
  </div>
</section>

<!-- DETAIL SECTION -->
<section class="py-16">
  <div class="max-w-6xl mx-auto px-6">

    <div class="bg-white shadow-lg rounded-2xl p-8 border border-slate-200">

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

        <!-- FOTO BUKU -->
        <div class="flex flex-col items-center">

          <!-- GAMBAR ASLI -->
          <img 
            src="{{ asset('storage/' . $book->gambar) }}"
              class="w-full h-48 object-cover" 
              alt="{{ $book->judul }}">

          <!-- USERNAME PENGUNGGAH -->
          <div class="mt-6 text-center space-y-1">

            <p class="text-sm text-slate-500">Diunggah oleh:</p>
            <p class="text-lg font-semibold text-slate-800">
              {{ '@' . $book->user->name }}
            </p>

            <p class="text-sm text-slate-600">
              Wilayah: <span class="font-semibold">{{ $book->kota }}</span>
            </p>

            <p class="text-sm text-slate-600">
              Tanggal Upload: 
              <span class="font-semibold">{{ $book->created_at->format('d M Y') }}</span>
            </p>

            <p class="text-sm font-semibold mt-1
                {{ $book->status == 'tersedia' ? 'text-green-600' : 'text-red-600' }}">
              ● {{ ucfirst($book->status) }}
            </p>

          </div>
        </div>

        <!-- DETAIL BUKU -->
        <div class="md:col-span-2 space-y-4">

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Judul Buku</h2>
            <p class="text-slate-600">{{ $book->judul }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Penulis</h2>
            <p class="text-slate-600">{{ $book->penulis }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Kategori</h2>
            <p class="text-slate-600">{{ $book->kategori }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Kondisi Buku</h2>
            <p class="text-slate-600">{{ $book->kondisi }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Jumlah</h2>
            <p class="text-slate-600">{{ $book->jumlah }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Jenis Transaksi</h2>
            <p class="text-slate-600">{{ $book->tipe }}</p>
          </div>

          <div>
            <h2 class="text-xl font-semibold text-slate-700">Deskripsi Buku</h2>
            <p class="text-slate-600 leading-relaxed text-justify">
              {{ $book->deskripsi }}
            </p>
          </div>

          <!-- BUTTON -->
          <div class="pt-4 flex flex-wrap gap-4">
            <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full shadow">
              Ajukan Penukaran
            </a>

            <a href="{{ url()->previous() }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-full shadow">
              Kembali
            </a>

            <button class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-full shadow">
              ★ Favoritkan
            </button>

          </div>

        </div>

      </div>

      <!-- CHAT SECTION (DUMMY) -->
      <div class="mt-12 bg-slate-50 p-6 rounded-2xl border border-slate-200 shadow-sm">

        <h2 class="text-2xl font-semibold text-slate-800 mb-4">Chat dengan Pengunggah</h2>

        <div class="h-64 overflow-y-auto p-4 bg-white border rounded-xl space-y-6">

          <p class="text-center text-slate-400">Belum ada pesan.</p>

        </div>

        <div class="mt-4 flex items-center gap-3">
          <input 
            type="text" 
            placeholder="Tulis pesan..."
            class="w-full border border-slate-300 rounded-full px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
          >

          <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full shadow">
            Kirim
          </button>
        </div>

      </div>

    </div>

  </div>
</section>

@endsection
