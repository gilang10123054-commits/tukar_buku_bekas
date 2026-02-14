@extends('app.app_after')

@section('title', 'Jelajahi Buku')

@section('content')

<!-- HEADER SECTION -->
<section class="bg-slate-50 py-14 border-b border-slate-200">
  <div class="max-w-6xl mx-auto px-6">
    <h1 class="text-4xl font-bold text-slate-900 mb-6 text-center">Jelajahi Koleksi Buku</h1>

    <form method="GET" action="{{ route('explore') }}">
<div class="flex flex-col md:flex-row items-center justify-between gap-4 mt-8">

    <!-- Search -->
    <div class="w-full md:w-1/2">
        <input 
            type="text" 
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari judul buku atau penulis..."
            class="w-full px-5 py-3 rounded-full border border-slate-300 focus:ring-2 focus:ring-blue-500 outline-none"
        >
    </div>

    <!-- Filter kategori -->
    <select name="kategori" 
            class="w-full md:w-1/4 px-5 py-3 rounded-full border border-slate-300 focus:ring-2 focus:ring-blue-500">
        <option value="">Semua Kategori</option>
        <option value="hobi-gaya-hidup" {{ request('kategori')=='Hobi-gaya-hidup' ? 'selected' : '' }}>Hobi & Gaya Hidup</option>
        <option value="fiksi" {{ request('kategori')=='fiksi' ? 'selected' : '' }}>Fiksi</option>
        <option value="non-fiksi" {{ request('kategori')=='non-fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
        <option value="pendidikan" {{ request('kategori')=='pendidikan' ? 'selected' : '' }}>Pendidikan</option>
        <option value="agama-spiritual" {{ request('kategori')=='agama-spiritual' ? 'selected' : '' }}>Agama & Spiritual</option>
        <option value="komik" {{ request('kategori')=='komik' ? 'selected' : '' }}>Komik</option>
        <option value="bisnis-keuangan" {{ request('kategori')=='bisnis-keuangan' ? 'selected' : '' }}>Bisnis & Keuangan</option>
        <option value="anak-anak" {{ request('kategori')=='anak-anak' ? 'selected' : '' }}>Anak & Anak</option>
    </select>

    <!-- Filter wilayah -->
    <select name="kota" 
            class="w-full md:w-1/4 px-5 py-3 rounded-full border border-slate-300 focus:ring-2 focus:ring-blue-500">
        <option value="">Semua Wilayah</option>
        <option value="Jakarta" {{ request('kota')=='Jakarta' ? 'selected' : '' }}>Jakarta</option>
        <option value="Bandung" {{ request('kota')=='Bandung' ? 'selected' : '' }}>Bandung</option>
        <option value="Surabaya" {{ request('kota')=='Surabaya' ? 'selected' : '' }}>Surabaya</option>
        <option value="Medan" {{ request('kota')=='Medan' ? 'selected' : '' }}>Medan</option>
        <option value="Yogyakarta" {{ request('kota')=='Yogyakarta' ? 'selected' : '' }}>Yogyakarta</option>
        <option value="Semarang" {{ request('kota')=='Semarang' ? 'selected' : '' }}>Semarang</option>
        <option value="Makassar" {{ request('kota')=='Makassar' ? 'selected' : '' }}>Makassar</option>
        <option value="Denpasar" {{ request('kota')=='Denpasar' ? 'selected' : '' }}>Denpasar</option>
        <option value="Palembang" {{ request('kota')=='Palembang' ? 'selected' : '' }}>Palembang</option>
        <option value="Balikpapan" {{ request('kota')=='Balikpapan' ? 'selected' : '' }}>Balikpapan</option>
    </select>

    <!-- Tombol SUBMIT -->
    <button class="px-5 py-3 bg-blue-600 text-white rounded-full hover:bg-blue-700">
        Filter
    </button>

</div>
</form>


  </div>
</section>

<!-- BOOK LIST -->
<section class="py-16 bg-white">
  <div class="max-w-6xl mx-auto px-6">

    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

      <!-- BOOK CARD -->
      @foreach ($books as $book)
      <div class="bg-white border border-slate-200 rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
      
          <img 
              src="{{ asset('storage/' . $book->gambar) }}"
              class="w-full h-48 object-cover" 
              alt="{{ $book->judul }}">
      
          <div class="p-5">
              
              <!-- Judul -->
              <h3 class="font-semibold text-lg mb-1">{{ $book->judul }}</h3>
      
              <!-- Penulis -->
              <p class="text-sm text-slate-600 mb-2">{{ $book->penulis }}</p>

              <p class="text-sm text-slate-600">
                Wilayah: <span class="font-semibold">{{ $book->kota }}</span>
              </p>

              <p class="text-sm text-slate-600 flex items-center">
                  Status:
              
                  @if ($book->status === 'tersedia')
                      <span class="ml-2 px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">
                          Tersedia
                      </span>
                  @else
                      <span class="ml-2 px-3 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full">
                          Tidak Tersedia
                      </span>
                  @endif
              </p>
              <!-- Username pengupload -->
              <p class="text-xs text-slate-500 mb-3">
                  Diunggah oleh: <b>{{ $book->user->name }}</b>
              </p>
      
              <div class="flex items-center justify-between">
      
                  <!-- Kategori -->
                  <span class="text-xs px-3 py-1 bg-blue-100 text-blue-600 rounded-full">
                      {{ $book->kategori }}
                  </span>
      
                  <!-- Tombol detail -->
                  <a href="{{ route('detail_book', $book->id) }}">
                      <button class="px-4 py-2 text-sm bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">
                          Lihat Detail
                      </button>
                  </a>
              </div>
      
          </div>
      </div>
      @endforeach


    </div>

    <!-- Pagination -->
    <div class="flex justify-center mt-14">
      <nav class="flex items-center gap-3">
        <button class="px-4 py-2 border border-slate-300 rounded-full hover:bg-slate-100">‹</button>
        <button class="px-4 py-2 bg-blue-600 text-white rounded-full">1</button>
        <button class="px-4 py-2 border border-slate-300 rounded-full hover:bg-slate-100">2</button>
        <button class="px-4 py-2 border border-slate-300 rounded-full hover:bg-slate-100">3</button>
        <button class="px-4 py-2 border border-slate-300 rounded-full hover:bg-slate-100">›</button>
      </nav>
    </div>

  </div>
</section>

@endsection
