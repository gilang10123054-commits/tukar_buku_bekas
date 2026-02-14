@extends('app.app_before')

@section('title', 'Bantuan')

@section('content')

<section class="bg-blue-600 py-16 text-white">
  <div class="max-w-3xl mx-auto px-6 text-center">
    <h1 class="text-4xl font-bold mb-3">Pusat Bantuan</h1>
    <p class="text-blue-100 text-lg">Kami siap membantu semua pertanyaanmu 📘</p>
  </div>
</section>

<section class="py-16 bg-gray-50">
  <div class="max-w-5xl mx-auto px-6">

    <!-- FAQ -->
    <div class="bg-white rounded-2xl shadow-lg p-8 border border-slate-200">
      <h2 class="text-2xl font-bold text-slate-800 mb-6 text-center">Pertanyaan yang Sering Diajukan</h2>

      <div class="space-y-6">

        <div>
          <h3 class="text-lg font-semibold text-slate-700">1. Bagaimana cara menukar buku?</h3>
          <p class="text-slate-600 mt-1">
            Kamu hanya perlu mengunggah buku, lalu ajukan permintaan tukar ke pengguna yang sesuai.
          </p>
        </div>

        <div>
          <h3 class="text-lg font-semibold text-slate-700">2. Apakah ada biaya transaksi?</h3>
          <p class="text-slate-600 mt-1">
            Tidak ada biaya apapun. Semua proses dilakukan secara gratis.
          </p>
        </div>

        <div>
          <h3 class="text-lg font-semibold text-slate-700">3. Bagaimana jika buku tidak sesuai?</h3>
          <p class="text-slate-600 mt-1">
            Kami sarankan untuk melakukan komunikasi lebih lanjut melalui chat sebelum menukar buku.
          </p>
        </div>

        <div>
          <h3 class="text-lg font-semibold text-slate-700">4. Apakah harus menggunakan data asli?</h3>
          <p class="text-slate-600 mt-1">
            Ya, demi keamanan kedua pihak, data yang digunakan harus valid.
          </p>
        </div>

      </div>
    </div>

  </div>
</section>

@endsection
