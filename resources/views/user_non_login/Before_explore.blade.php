@extends('app.app_before')

@section('title', 'Jelajahi Buku')

@section('content')

<!-- HEADER SECTION -->

<!-- BOOK LIST -->
<section class="py-16 bg-white">
  <div class="max-w-6xl mx-auto px-6">

    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

      @foreach ($books as $book)
      <div class="bg-white border border-slate-200 rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
        
        <!-- Thumbnail -->
        <img 
          src="{{ asset('storage/' . $book->gambar) }}"
              class="w-full h-48 object-cover" 
              alt="{{ $book->judul }}">

        <div class="p-5">
          
          <!-- Judul -->
          <h3 class="font-semibold text-lg mb-1">{{ $book->judul }}</h3>

          <!-- Penulis -->
          <p class="text-sm text-slate-600 mb-2">{{ $book->penulis }}</p> 

          <!-- Username pengupload -->
          <p class="text-xs text-slate-500 mb-3">
              Diunggah oleh: <b>{{ $book->user->name }}</b>
          </p>

          <div class="flex items-center justify-between">
            
            <!-- Kategori -->
            <span class="text-xs px-3 py-1 bg-blue-100 text-blue-600 rounded-full">
              {{ $book->kategori }}
            </span>

            <!-- Button -->
            <a 
              href="{{ route('detail_book2', $book->id) }}" 
              class="px-4 py-2 text-sm bg-blue-600 text-white rounded-full hover:bg-blue-700 transition"
            >
              Lihat Detail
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
