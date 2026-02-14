@extends('app.app_before')

@section('title', 'Nama Website')

@section('content')

<!-- Hero Section -->
  <section class="relative overflow-hidden">
    <div class="grid md:grid-cols-2 items-center gap-10 max-w-6xl mx-auto px-6 py-20">
      <div>
        <h1 class="text-5xl font-extrabold leading-tight text-slate-900 mb-6">
          Tukar Buku Bekasmu, <br> Temukan Bacaan Baru!
        </h1>
        <p class="text-lg text-slate-600 mb-8">
          Platform C2C tempat kamu bisa menukar, menjual, atau mencari buku bekas dengan mudah dan gratis.  
          Dapatkan buku yang kamu inginkan sambil membantu lingkungan 🌱.
        </p>
        <div class="flex flex-wrap gap-4">
          <a href="{{ route('before_explore') }}" class="px-6 py-3 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">
            Jelajahi Buku
          </a>
          <a href="{{ route('login_user') }}" class="px-6 py-3 border border-blue-600 text-blue-600 rounded-full hover:bg-blue-50 transition">
            Tukar Buku Sekarang
          </a>
        </div>
      </div>
      <div>
        <img src="{{ asset('img/buku.jpg') }}"
             alt="Buku Bekas" 
             class="rounded-2xl shadow-lg object-cover w-full h-[420px]" />
      </div>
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

  <!-- Fitur Utama -->
  <section id="features" class="bg-white py-20">
    <div class="max-w-6xl mx-auto px-6">
      <h2 class="text-3xl font-bold text-center mb-12 text-slate-900">
        Mengapa Memilih Platform Ini?
      </h2>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="p-6 border border-slate-200 rounded-2xl text-center hover:shadow-lg transition">
          <div class="text-blue-600 mb-4 text-4xl">📚</div>
          <h3 class="font-semibold text-xl mb-2">Tukar Buku dengan Mudah</h3>
          <p class="text-slate-600 text-sm">Temukan pembaca lain yang ingin bertukar buku dengan sistem saling menguntungkan.</p>
        </div>
        <div class="p-6 border border-slate-200 rounded-2xl text-center hover:shadow-lg transition">
          <div class="text-blue-600 mb-4 text-4xl">💬</div>
          <h3 class="font-semibold text-xl mb-2">Interaksi Langsung</h3>
          <p class="text-slate-600 text-sm">Chat langsung dengan pengguna lain untuk negosiasi atau tukar buku yang kamu inginkan.</p>
        </div>
        <div class="p-6 border border-slate-200 rounded-2xl text-center hover:shadow-lg transition">
          <div class="text-blue-600 mb-4 text-4xl">🌍</div>
          <h3 class="font-semibold text-xl mb-2">Ramah Lingkungan</h3>
          <p class="text-slate-600 text-sm">Dengan menukar buku, kamu membantu mengurangi limbah dan mendukung kebiasaan membaca berkelanjutan.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Ajak Bergabung -->
  <section id="upload" class="py-20 bg-blue-600 text-white text-center">
    <div class="max-w-3xl mx-auto px-6">
      <h2 class="text-3xl font-bold mb-4">Punya Buku yang Tak Terpakai?</h2>
      <p class="mb-8 text-blue-100 text-lg">Yuk, tukar buku bekasmu dan bantu orang lain mendapatkan bacaan menarik tanpa biaya!</p>
      <a href="{{ route('login_user') }}" class="px-8 py-3 bg-white text-blue-700 font-medium rounded-full hover:bg-blue-100 transition">
        Upload Buku Sekarang
      </a>
    </div>
  </section>
@endsection