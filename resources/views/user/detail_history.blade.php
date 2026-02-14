@extends('app.app_after')

@section('title', 'Detail Riwayat Tukar Buku')

@section('content')

<section class="bg-slate-100 py-14 border-b border-slate-200">
  <div class="max-w-4xl mx-auto px-6 text-center">
    <h1 class="text-3xl font-bold text-slate-900">Detail Tukar Buku</h1>
    <p class="text-slate-600 mt-2">
      Lihat detail lengkap proses pertukaran bukumu 📚
    </p>
  </div>
</section>

<section class="py-16">
  <div class="max-w-4xl mx-auto px-6">

    <!-- CARD -->
    <div class="bg-white rounded-2xl shadow border border-slate-200 p-8">

      <!-- GRID BUKU -->
      <div class="grid md:grid-cols-3 gap-10">

        <!-- Buku Kamu -->
        <div class="text-center">
          <img 
            src="{{ asset('storage/' . $trade->userBook->gambar) }}"
            class="w-40 h-56 object-cover rounded-xl mx-auto mb-3 shadow"
            alt="{{ $trade->userBook->judul }}"
          >
          <h3 class="font-semibold text-slate-800">Buku Kamu</h3>
          <p class="text-sm text-slate-500">{{ $trade->userBook->judul }}</p>
        </div>

        <!-- ICON -->
        <div class="flex flex-col items-center justify-center">
          <div class="text-5xl">🔄</div>
          <p class="mt-2 text-slate-500">Ditukar dengan</p>
        </div>

        <!-- Buku Partner -->
        <div class="text-center">
          <img 
            src="{{ asset('storage/' . $trade->book->gambar) }}"
            class="w-40 h-56 object-cover rounded-xl mx-auto mb-3 shadow"
            alt="{{ $trade->book->judul }}"
          >
          <h3 class="font-semibold text-slate-800">Buku Partner</h3>
          <p class="text-sm text-slate-500">{{ $trade->book->judul }}</p>
        </div>

      </div>

      <!-- STATUS -->
      <div class="mt-10 text-center">
        @if($trade->status == 'pending')
          <span class="px-5 py-2 text-sm bg-yellow-100 text-yellow-700 rounded-full">
            ⏳ Menunggu Konfirmasi
          </span>
        @elseif($trade->status == 'diterima')
          <span class="px-5 py-2 text-sm bg-blue-100 text-blue-700 rounded-full">
            ✔ Disetujui
          </span>
        @elseif($trade->status == 'selesai')
          <span class="px-5 py-2 text-sm bg-green-100 text-green-700 rounded-full">
            🎉 Selesai
          </span>
        @elseif($trade->status == 'ditolak')
          <span class="px-5 py-2 text-sm bg-red-100 text-red-700 rounded-full">
            ✖ Dibatalkan
          </span>
        @endif
      </div>

      <!-- TIMELINE -->
      <div class="mt-12">
        <h3 class="font-semibold text-slate-800 mb-4">Timeline Proses</h3>

        <div class="space-y-5 border-l-2 border-slate-300 pl-5">

          <div>
            <div class="text-green-600 font-semibold">✔ Pengajuan Dikirim</div>
            <p class="text-sm text-slate-500">{{ $trade->created_at->format('d M Y - H:i') }}</p>
          </div>

          @if($trade->status != 'pending')
          <div>
            <div class="text-blue-600 font-semibold">✔ Disetujui</div>
            <p class="text-sm text-slate-500">{{ $trade->updated_at->format('d M Y - H:i') }}</p>
          </div>
          @endif

          @if($trade->status == 'selesai')
          <div>
            <div class="text-green-600 font-semibold">🎉 Selesai</div>
            <p class="text-sm text-slate-500">Buku telah ditukar</p>
          </div>
          @elseif($trade->status == 'pending')
          <div>
            <div class="text-slate-500 font-semibold">⌛ Dalam Proses</div>
            <p class="text-sm text-slate-400">Sedang menunggu konfirmasi...</p>
          </div>
          @elseif($trade->status == 'ditolak')
          <div>
            <div class="text-red-600 font-semibold">✖ Ditolak</div>
            <p class="text-sm text-slate-500">Pengajuan dibatalkan oleh partner</p>
          </div>
          @endif

        </div>
      </div>

      <!-- INFORMASI PARTNER -->
      <div class="mt-12">
        <h3 class="font-semibold text-slate-800 mb-4">Informasi Partner</h3>
        <div class="bg-slate-50 border border-slate-200 p-5 rounded-xl">
          <p class="text-sm"><span class="font-medium text-slate-700">Nama: </span> {{ $trade->book->user->name }}</p>
          <p class="text-sm"><span class="font-medium text-slate-700">Wilayah: </span> {{ $trade->book->kota }}</p>
          <p class="text-sm"><span class="font-medium text-slate-700">No. WhatsApp: </span> {{ $trade->book->user->no_phone ?? '-' }}</p>
        </div>
      </div>

      <!-- BUTTONS -->
      <div class="mt-12 flex flex-wrap gap-4 justify-center">

        <a href="{{ route('trade.history') }}"
          class="px-6 py-2 bg-slate-200 text-slate-700 rounded-full hover:bg-slate-300 transition">
          ← Kembali
        </a>

        @if($trade->book->user->no_wa)
        <a href="https://wa.me/{{ $trade->book->user->no_wa }}"
          class="px-6 py-2 bg-green-600 text-white rounded-full hover:bg-green-700 transition">
          Hubungi Partner
        </a>
        @endif

      </div>

    </div>
  </div>
</section>

@endsection
