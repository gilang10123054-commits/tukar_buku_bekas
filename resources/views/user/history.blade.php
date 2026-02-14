@extends('app.app_after')

@section('title', 'Riwayat Tukar Buku')

@section('content')

<!-- HEADER -->
<section class="bg-slate-100 py-14 border-b border-slate-200">
  <div class="max-w-5xl mx-auto px-6 text-center">
    <h1 class="text-4xl font-bold text-slate-900">Riwayat Tukar Buku</h1>
    <p class="text-slate-600 mt-2">
      Lihat semua aktivitas tukar buku yang pernah kamu lakukan 📚✨
    </p>
  </div>
</section>

<!-- LIST RIWAYAT -->
<section class="py-16">
  <div class="max-w-5xl mx-auto px-6 space-y-8">

    <!-- LOOP DATA TRADE -->
    @forelse($trades as $trade)
    <div class="bg-white border border-slate-200 shadow rounded-2xl p-6 hover:shadow-lg transition">

      <div class="grid md:grid-cols-3 gap-6 items-center">

        <!-- FOTO BUKU KAMU -->
        <div class="text-center">
          <img 
            src="{{ asset('storage/' . $trade->userBook->gambar) }}" 
            class="w-32 h-44 object-cover rounded-xl mx-auto mb-3"
            alt="{{ $trade->userBook->judul }}"
          >
          <h3 class="font-medium text-slate-800 text-sm">Buku Kamu</h3>
          <p class="text-xs text-slate-500">{{ $trade->userBook->judul }}</p>
        </div>

        <!-- ICON -->
        <div class="flex flex-col items-center justify-center">
          <div class="text-4xl">🔄</div>
          <span class="text-sm text-slate-500 mt-2">Ditukar dengan</span>
        </div>

        <!-- FOTO BUKU LAWAN TUKAR -->
        <div class="text-center">
          <img 
            src="{{ asset('storage/' . $trade->book->gambar) }}" 
            class="w-32 h-44 object-cover rounded-xl mx-auto mb-3"
            alt="{{ $trade->book->judul }}"
          >
          <h3 class="font-medium text-slate-800 text-sm">Buku Partner</h3>
          <p class="text-xs text-slate-500">{{ $trade->book->judul }}</p>
        </div>

      </div>

      <div class="border-t border-slate-200 mt-6 pt-4 flex flex-wrap justify-between items-center">

        <!-- STATUS -->
        <div>
          @if ($trade->status == 'pending')
            <span class="px-4 py-1 text-sm bg-yellow-100 text-yellow-700 rounded-full">
              ⏳ Menunggu Konfirmasi
            </span>
          @elseif ($trade->status == 'diterima')
            <span class="px-4 py-1 text-sm bg-blue-100 text-blue-700 rounded-full">
              ✔ Disetujui
            </span>
          @elseif ($trade->status == 'selesai')
            <span class="px-4 py-1 text-sm bg-green-100 text-green-700 rounded-full">
              🎉 Selesai
            </span>
          @elseif ($trade->status == 'ditolak')
            <span class="px-4 py-1 text-sm bg-red-100 text-red-700 rounded-full">
              ✖ Dibatalkan
            </span>
          @endif
        </div>

        <!-- TOMBOL -->
        <a href="{{ route('trade.detail_history', $trade->id) }}" 
            class="px-5 py-2 text-sm bg-blue-600 text-white rounded-full">
            Lihat Detail
        </a>


      </div>

    </div>
    @empty
      <p class="text-center text-slate-500">Belum ada pengajuan penukaran.</p>
    @endforelse

  </div>
</section>

@endsection
