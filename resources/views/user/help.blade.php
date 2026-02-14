@extends('app.app_after')

@section('title', 'Bantuan')

@section('content')

<!-- HEADER -->
<section class="bg-blue-600 py-16 text-white">
  <div class="max-w-3xl mx-auto px-6 text-center">
    <h1 class="text-4xl font-bold mb-3">Pusat Bantuan</h1>
    <p class="text-blue-100 text-lg">Temukan jawaban dan bantuan terkait platform tukar buku 📚✨</p>
  </div>
</section>

<!-- HELP SECTION -->
<section class="py-16 bg-gray-50">
  <div class="max-w-5xl mx-auto px-6">

    <!-- SEARCH BAR -->
    <div class="mb-10 text-center">
      <input 
        type="text" 
        placeholder="Cari pertanyaan..."
        class="w-full md:w-1/2 px-4 py-3 rounded-full border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"
      >
    </div>

    <!-- FAQ CARD -->
    <div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-200">

      <h2 class="text-2xl font-semibold text-slate-800 mb-6">Pertanyaan yang Sering Diajukan</h2>

      <!-- FAQ ITEM -->
      <div class="space-y-6">

        <div class="border-b pb-4">
          <h3 class="text-lg font-semibold text-slate-700">Bagaimana cara menukar buku?</h3>
          <p class="text-slate-600 mt-1">
            Kamu bisa mengunggah buku melalui halaman <strong>Tukar Buku</strong>, lalu tunggu hingga ada pengguna yang tertarik untuk menukarnya.
          </p>
        </div>

        <div class="border-b pb-4">
          <h3 class="text-lg font-semibold text-slate-700">Apakah menukar buku berbayar?</h3>
          <p class="text-slate-600 mt-1">
            Tidak. Sistem tukar buku ini GRATIS. Kamu hanya perlu menyepakati proses pengiriman bersama pengguna lainnya.
          </p>
        </div>

        <div class="border-b pb-4">
          <h3 class="text-lg font-semibold text-slate-700">Bagaimana jika buku tidak sesuai kondisi?</h3>
          <p class="text-slate-600 mt-1">
            Kamu bisa melaporkan pengguna tersebut ke pusat bantuan melalui fitur <strong>Laporan Pengguna</strong>.
          </p>
        </div>

        <div class="border-b pb-4">
          <h3 class="text-lg font-semibold text-slate-700">Bisakah saya menjual buku selain menukar?</h3>
          <p class="text-slate-600 mt-1">
            Ya, kamu dapat memilih opsi <strong>Jual Buku</strong> pada formulir unggah.
          </p>
        </div>

        <div class="border-b pb-4">
          <h3 class="text-lg font-semibold text-slate-700">Bagaimana menghubungi admin?</h3>
          <p class="text-slate-600 mt-1">
            Kamu bisa menghubungi admin melalui email: 
            <span class="font-medium text-blue-600">support@bukuexchange.id</span>
            atau melalui formulir kontak di bawah ini.
          </p>
        </div>
         <div class="border-b pb-4">
          <h3 class="text-lg font-semibold text-slate-700">Apakah boleh menukar buku non-fisik (ebook)?</h3>
          <p class="text-slate-600 mt-1">
            Untuk saat ini, platform hanya mengizinkan buku fisik untuk menjaga legalitas hak cipta.
          </p>
        </div>

      </div>

    </div>

    <!-- CONTACT FORM -->
    <div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-200 mt-10">

      <h2 class="text-2xl font-semibold text-slate-800 mb-6">Butuh Bantuan Lebih Lanjut?</h2>

      <form class="space-y-6" action="{{ route('reports.store') }}" method="POST">
        @csrf

        {{-- Nama (Opsional / Otomatis) --}}
        <div>
          <label class="block font-medium text-slate-700 mb-2">Nama</label>
          <input 
            type="text"
            class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100 text-gray-500 focus:outline-none cursor-not-allowed"
            value="{{ Auth::user()->name ?? 'Guest' }}"
            readonly
          >
        </div>

        {{-- Email (Opsional / Otomatis) --}}
        <div>
          <label class="block font-medium text-slate-700 mb-2">Email</label>
          <input 
            type="email"
            class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100 text-gray-500 focus:outline-none cursor-not-allowed"
            value="{{ Auth::user()->email ?? 'guest@example.com' }}"
            readonly
          >
        </div>
        
        {{-- Identifier Terlapor (Opsional) --}}
        <div>
          <label class="block font-medium text-slate-700 mb-2">Username / Email Terlapor (Opsional)</label>
          <input 
            type="text"
            name="reported_identifier"
            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
            placeholder="Masukkan username atau email user yang ingin dilaporkan"
          >
        </div>

        <div>
          <label class="block font-medium text-slate-700 mb-2">Subjek Masalah</label>
          <input 
            type="text"
            name="subject"
            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
            placeholder="Contoh: Bug pada fitur chat"
            required
          >
        </div>

        <div>
          <label class="block font-medium text-slate-700 mb-2">Pesan</label>
          <textarea 
            name="description"
            rows="4"
            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
            placeholder="Tulis kendalamu di sini..."
            required
          ></textarea>
        </div>

        <button 
          type="submit"
          class="w-full bg-blue-600 text-white py-3 rounded-full font-medium hover:bg-blue-700 transition"
        >
          Kirim Pesan
        </button>

      </form>

    </div>

  </div>
</section>

@endsection
