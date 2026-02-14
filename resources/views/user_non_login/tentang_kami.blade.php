@extends('app.app_before')

@section('title', 'Tentang Kami')

@section('content')

<!-- HERO SECTION -->
<section class="bg-blue-600 py-20 text-white text-center">
  <div class="max-w-4xl mx-auto px-6">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Tentang Kami</h1>
    <p class="text-blue-100 text-lg">
      Platform C2C untuk menukar, menjual, dan berbagi buku secara mudah, aman, dan ramah lingkungan 📚🌱
    </p>
  </div>
</section>

<!-- MISI -->
<section class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

    <div>
      <h2 class="text-3xl font-bold text-slate-900 mb-6">Misi Kami</h2>
      <p class="text-slate-600 leading-relaxed mb-4">
        Kami hadir untuk membantu para pembaca menemukan buku baru tanpa harus membeli buku baru. 
        Selain menghemat biaya, kamu juga berkontribusi dalam pengurangan limbah dan mendukung 
        budaya membaca di masyarakat.
      </p>
      <p class="text-slate-600 leading-relaxed">
        Platform ini dirancang sebagai ruang bertemu antara sesama pembaca untuk saling bertukar buku,
        berinteraksi, dan berbagi rekomendasi bacaan.
      </p>
    </div>

    <div class="text-center">
      <img 
        src="https://cdn.pixabay.com/photo/2016/11/29/02/24/books-1868068_1280.jpg"
        class="rounded-2xl shadow-lg object-cover w-full h-80"
      >
    </div>

  </div>
</section>

<!-- KEUNGGULAN -->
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

<!-- CARA KERJA -->
<section class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-6">

    <h2 class="text-3xl font-bold text-center mb-12 text-slate-900">Bagaimana Cara Kerjanya?</h2>

    <div class="grid md:grid-cols-3 gap-10">

      <div class="text-center">
        <div class="w-16 h-16 bg-blue-600 text-white flex items-center justify-center rounded-full mx-auto text-xl font-bold">1</div>
        <h3 class="font-semibold text-lg mt-4 mb-2">Upload Buku</h3>
        <p class="text-slate-600 text-sm">Unggah foto & detail buku yang ingin kamu tukar.</p>
      </div>

      <div class="text-center">
        <div class="w-16 h-16 bg-blue-600 text-white flex items-center justify-center rounded-full mx-auto text-xl font-bold">2</div>
        <h3 class="font-semibold text-lg mt-4 mb-2">Cari Partner</h3>
        <p class="text-slate-600 text-sm">Temukan pengguna lain yang ingin bertukar buku.</p>
      </div>

      <div class="text-center">
        <div class="w-16 h-16 bg-blue-600 text-white flex items-center justify-center rounded-full mx-auto text-xl font-bold">3</div>
        <h3 class="font-semibold text-lg mt-4 mb-2">Lakukan Penukaran</h3>
        <p class="text-slate-600 text-sm">Setujui proses tukar dan lakukan transaksi secara aman.</p>
      </div>

    </div>

  </div>
</section>

<!-- TIM KAMI -->
<section class="py-20 bg-slate-50">
  <div class="max-w-6xl mx-auto px-6">
    
    <h2 class="text-3xl font-bold text-center mb-12 text-slate-900">Tim Pengembang</h2>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-10">

      <div class="text-center">
        <img 
          src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png"
          class="w-28 h-28 rounded-full mx-auto mb-4 border border-slate-300"
        >
        <h3 class="font-semibold text-lg">Jey Nintho</h3>
        <p class="text-slate-600 text-sm">Founder & Developer</p>
      </div>

      <div class="text-center">
        <img 
          src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png"
          class="w-28 h-28 rounded-full mx-auto mb-4 border border-slate-300"
        >
        <h3 class="font-semibold text-lg">Tim Desain</h3>
        <p class="text-slate-600 text-sm">UI/UX Designer</p>
      </div>

      <div class="text-center">
        <img 
          src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png"
          class="w-28 h-28 rounded-full mx-auto mb-4 border border-slate-300"
        >
        <h3 class="font-semibold text-lg">Tim Backend</h3>
        <p class="text-slate-600 text-sm">Laravel Engineer</p>
      </div>

    </div>

  </div>
</section>

@endsection
