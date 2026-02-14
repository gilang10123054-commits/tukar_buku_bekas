@extends('app.app_after')

@section('title', 'Nama Website')

@section('content')

<!-- Section Hero -->
  <section class="max-w-6xl mx-auto px-6 py-16 text-center">
    <h1 class="text-4xl font-bold text-gray-900 mb-4">
      Selamat Datang di <span class="text-blue-600">Tukar Buku</span> 📚
    </h1>
    <p class="text-lg text-gray-600 mb-8">
      Platform komunitas untuk menukar buku bekas dengan pembaca lain di seluruh Indonesia.
    </p>

    <div class="flex justify-center gap-4">
      <a href="{{ route('swap') }}">
        <button class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
          Tukar Buku Sekarang
        </button>
      </a>
      <a href="{{ route('explore') }}">
        <button class="px-6 py-3 bg-white border border-gray-300 rounded-lg shadow hover:bg-gray-100 transition">
          Jelajahi Koleksi
        </button>
      </a>
    </div>
  </section>

  <!-- Section Kategori Buku -->
  <section class="max-w-6xl mx-auto px-6 py-12">
    <h2 class="text-2xl font-semibold text-gray-900 mb-6 text-center">Kategori</h2>
  
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
  
      <!-- Fiksi -->
      <a href="{{ route('explore', ['kategori' => 'fiksi']) }}" 
         class="bg-white p-4 rounded-xl shadow hover:shadow-md transition text-center block">
        <img src="{{ asset('img/fiksi.png') }}" class="w-12 mx-auto mb-2" alt="Fiksi">
        <h3 class="font-medium text-gray-700">Fiksi</h3>
      </a>
  
      <!-- Non-Fiksi -->
      <a href="{{ route('explore', ['kategori' => 'non-fiksi']) }}" 
         class="bg-white p-4 rounded-xl shadow hover:shadow-md transition text-center block">
        <img src="{{ asset('img/non_fiksi.png') }}" class="w-12 mx-auto mb-2" alt="Non-Fiksi">
        <h3 class="font-medium text-gray-700">Non-Fiksi</h3>
      </a>
  
      <!-- Pendidikan -->
      <a href="{{ route('explore', ['kategori' => 'pendidikan']) }}" 
         class="bg-white p-4 rounded-xl shadow hover:shadow-md transition text-center block">
        <img src="{{ asset('img/education.png') }}" class="w-12 mx-auto mb-2" alt="Pendidikan">
        <h3 class="font-medium text-gray-700">Pendidikan</h3>
      </a>
  
      <!-- Komik & Manga -->
      <a href="{{ route('explore', ['kategori' => 'komik']) }}" 
         class="bg-white p-4 rounded-xl shadow hover:shadow-md transition text-center block">
        <img src="{{ asset('img/comics.png') }}" class="w-12 mx-auto mb-2" alt="Komik">
        <h3 class="font-medium text-gray-700">Komik & Manga</h3>
      </a>
  
      <!-- Agama -->
      <a href="{{ route('explore', ['kategori' => 'agama']) }}" 
         class="bg-white p-4 rounded-xl shadow hover:shadow-md transition text-center block">
        <img src="{{ asset('img/religion.png') }}" class="w-12 mx-auto mb-2" alt="Agama">
        <h3 class="font-medium text-gray-700">Agama & Spiritual</h3>
      </a>
  
      <!-- Anak-anak -->
      <a href="{{ route('explore', ['kategori' => 'anak-anak']) }}" 
         class="bg-white p-4 rounded-xl shadow hover:shadow-md transition text-center block">
        <img src="{{ asset('img/children.png') }}" class="w-12 mx-auto mb-2" alt="Anak-anak">
        <h3 class="font-medium text-gray-700">Anak-anak</h3>
      </a>
  
      <!-- Bisnis & Keuangan -->
      <a href="{{ route('explore', ['kategori' => 'bisnis']) }}" 
         class="bg-white p-4 rounded-xl shadow hover:shadow-md transition text-center block">
        <img src="{{ asset('img/chart.png') }}" class="w-12 mx-auto mb-2" alt="Bisnis">
        <h3 class="font-medium text-gray-700">Bisnis & Keuangan</h3>
      </a>
  
      <!-- Hobi -->
      <a href="{{ route('explore', ['kategori' => 'hobi']) }}" 
         class="bg-white p-4 rounded-xl shadow hover:shadow-md transition text-center block">
        <img src="{{ asset('img/hobbies.png') }}" class="w-12 mx-auto mb-2" alt="Hobi">
        <h3 class="font-medium text-gray-700">Hobi & Gaya Hidup</h3>
      </a>
  
    </div>
  </section>


  <div class="max-w-6xl mx-auto p-4">
      <div class="mb-4 border-b border-gray-300 pb-4">
        <h2 class="text-2xl font-semibold text-slate-900">Frequently Asked Questions</h2>
      </div>

      <div class="divide-y divide-gray-300">
        <div class="accordion" role="accordion">
          <button type="button" class="toggle-button cursor-pointer w-full text-base outline-none text-left font-medium py-6 text-blue-700 hover:text-blue-700 flex items-center">
            <span class="mr-4">Bagaimana cara menukar buku?</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-[14px] h-[14px] fill-current ml-auto shrink-0">
              <path d="M40.421 215.579H471.579C493.868 215.579 512 233.711 512 256s-18.132 40.421-40.421 40.421H40.421C18.132 296.421 0 278.289 0 256s18.132-40.421 40.421-40.421z" />
              <path class="plus hidden" d="M215.579 40.421C215.579 18.132 233.711 0 256 0s40.421 18.132 40.421 40.421v431.158C296.421 493.868 278.289 512 256 512s-40.421-18.132-40.421-40.421V40.421z" />
            </svg>
          </button>
          <div class="content pb-6 max-h-[1000px] overflow-hidden transition-all duration-300">
            <p class="text-[15px] text-slate-600 leading-relaxed">
               Kamu bisa mengunggah buku melalui halaman <strong>Tukar Buku</strong>, lalu tunggu hingga ada pengguna yang tertarik untuk menukarnya.
            </p>
          </div>
        </div>

        <div class="accordion" role="accordion">
          <button type="button" class="toggle-button cursor-pointer w-full text-base outline-none text-left font-medium py-6 text-slate-900 hover:text-blue-700 flex items-center">
            <span class="mr-4">Apakah menukar buku berbayar?</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-[14px] h-[14px] fill-current ml-auto shrink-0">
              <path d="M40.421 215.579H471.579C493.868 215.579 512 233.711 512 256s-18.132 40.421-40.421 40.421H40.421C18.132 296.421 0 278.289 0 256s18.132-40.421 40.421-40.421z" />
              <path class="plus" d="M215.579 40.421C215.579 18.132 233.711 0 256 0s40.421 18.132 40.421 40.421v431.158C296.421 493.868 278.289 512 256 512s-40.421-18.132-40.421-40.421V40.421z" />
            </svg>
          </button>
          <div class="content invisible max-h-0 overflow-hidden transition-all duration-300">
            <p class="text-[15px] text-slate-600 leading-relaxed">
              Tidak. Sistem tukar buku ini GRATIS. Kamu hanya perlu menyepakati proses pengiriman bersama pengguna lainnya.
            </p>
          </div>
        </div>

        <div class="accordion" role="accordion">
          <button type="button" class="toggle-button cursor-pointer w-full text-base outline-none text-left font-medium py-6 text-slate-900 hover:text-blue-700 flex items-center">
            <span class="mr-4">Bagaimana jika buku tidak sesuai kondisi?</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-[14px] h-[14px] fill-current ml-auto shrink-0">
              <path d="M40.421 215.579H471.579C493.868 215.579 512 233.711 512 256s-18.132 40.421-40.421 40.421H40.421C18.132 296.421 0 278.289 0 256s18.132-40.421 40.421-40.421z" />
              <path class="plus" d="M215.579 40.421C215.579 18.132 233.711 0 256 0s40.421 18.132 40.421 40.421v431.158C296.421 493.868 278.289 512 256 512s-40.421-18.132-40.421-40.421V40.421z" />
            </svg>
          </button>
          <div class="content invisible max-h-0 overflow-hidden transition-all duration-300">
            <p class="text-[15px] text-slate-600 leading-relaxed">
              Kamu bisa melaporkan pengguna tersebut ke pusat bantuan melalui fitur <strong>Laporan Pengguna</strong>.
            </p>
          </div>
        </div>

        <div class="accordion" role="accordion">
          <button type="button" class="toggle-button cursor-pointer w-full text-base outline-none text-left font-medium py-6 text-slate-900 hover:text-blue-700 flex items-center">
            <span class="mr-4">Bisakah saya menjual buku selain menukar?</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-[14px] h-[14px] fill-current ml-auto shrink-0">
              <path d="M40.421 215.579H471.579C493.868 215.579 512 233.711 512 256s-18.132 40.421-40.421 40.421H40.421C18.132 296.421 0 278.289 0 256s18.132-40.421 40.421-40.421z" />
              <path class="plus" d="M215.579 40.421C215.579 18.132 233.711 0 256 0s40.421 18.132 40.421 40.421v431.158C296.421 493.868 278.289 512 256 512s-40.421-18.132-40.421-40.421V40.421z" />
            </svg>
          </button>
          <div class="content invisible max-h-0 overflow-hidden transition-all duration-300">
            <p class="text-[15px] text-slate-600 leading-relaxed">
              Tidak, Karena Platform ini hanya melakukan Transaksi <strong>Tukar Buku</strong>
            </p>
          </div>
        </div>

        <div class="accordion" role="accordion">
          <button type="button" class="toggle-button cursor-pointer w-full text-base outline-none text-left font-medium py-6 text-slate-900 hover:text-blue-700 flex items-center">
            <span class="mr-4">Bagaimana menghubungi admin?</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-[14px] h-[14px] fill-current ml-auto shrink-0">
              <path d="M40.421 215.579H471.579C493.868 215.579 512 233.711 512 256s-18.132 40.421-40.421 40.421H40.421C18.132 296.421 0 278.289 0 256s18.132-40.421 40.421-40.421z" />
              <path class="plus" d="M215.579 40.421C215.579 18.132 233.711 0 256 0s40.421 18.132 40.421 40.421v431.158C296.421 493.868 278.289 512 256 512s-40.421-18.132-40.421-40.421V40.421z" />
            </svg>
          </button>
          <div class="content invisible max-h-0 overflow-hidden transition-all duration-300">
           <p class="text-slate-600 mt-1">
            Kamu bisa menghubungi admin melalui email: 
            <span class="font-medium text-blue-600">support@bukuexchange.id</span>
            atau melalui formulir kontak di bawah ini.
          </p>
          </div>
        </div>

        <div class="accordion" role="accordion">
          <button type="button" class="toggle-button cursor-pointer w-full text-base outline-none text-left font-medium py-6 text-slate-900 hover:text-blue-700 flex items-center">
            <span class="mr-4">Apakah boleh menukar buku non-fisik (ebook)??</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-[14px] h-[14px] fill-current ml-auto shrink-0">
              <path d="M40.421 215.579H471.579C493.868 215.579 512 233.711 512 256s-18.132 40.421-40.421 40.421H40.421C18.132 296.421 0 278.289 0 256s18.132-40.421 40.421-40.421z" />
              <path class="plus" d="M215.579 40.421C215.579 18.132 233.711 0 256 0s40.421 18.132 40.421 40.421v431.158C296.421 493.868 278.289 512 256 512s-40.421-18.132-40.421-40.421V40.421z" />
            </svg>
          </button>
          <div class="content invisible max-h-0 overflow-hidden transition-all duration-300">
            <p class="text-[15px] text-slate-600 leading-relaxed">
              Untuk saat ini, platform hanya mengizinkan buku fisik untuk menjaga legalitas hak cipta.
            </p>
          </div>
        </div>
      </div>
    </div>

    <section class="py-20 bg-slate-50">
  <div class="max-w-6xl mx-auto px-6">

    <h2 class="text-3xl font-bold text-center text-slate-900 mb-12">Mengapa Memilih Kami?</h2>

    <div class="grid md:grid-cols-3 gap-8">

      <div class="bg-white p-8 rounded-2xl shadow text-center border border-slate-200">
        <div class="text-4xl mb-4">📚</div>
        <h3 class="text-xl font-semibold mb-2">Tukar Buku dengan Mudah</h3>
        <p class="text-slate-600 text-sm">Platform sederhana & mudah digunakan untuk semua kalangan.</p>
      </div>

      <div class="bg-white p-8 rounded-2xl shadow text-center border border-slate-200">
        <div class="text-4xl mb-4">🔒</div>
        <h3 class="text-xl font-semibold mb-2">Transaksi Aman</h3>
        <p class="text-slate-600 text-sm">Kami menyediakan fitur chat untuk negosiasi yang aman.</p>
      </div>

      <div class="bg-white p-8 rounded-2xl shadow text-center border border-slate-200">
        <div class="text-4xl mb-4">🌍</div>
        <h3 class="text-xl font-semibold mb-2">Ramah Lingkungan</h3>
        <p class="text-slate-600 text-sm">Mengurangi limbah dan mendukung kebiasaan membaca berkelanjutan.</p>
      </div>

    </div>

  </div>
</section>

@endsection