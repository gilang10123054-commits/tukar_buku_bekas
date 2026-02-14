<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Terms & Conditions</title>
</head>
<body class="bg-gray-50">

  <!-- HEADER -->
  <section class="bg-blue-600 py-16 text-white">
    <div class="max-w-3xl mx-auto px-6 text-center">
      <h1 class="text-4xl font-bold mb-3">Terms & Conditions</h1>
      <p class="text-blue-100 text-lg">
        Ketentuan penggunaan layanan platform tukar buku 📚
      </p>
    </div>
  </section>

  <!-- CONTENT -->
  <section class="py-16">
    <div class="max-w-4xl mx-auto px-6">

      <div class="bg-white shadow-lg rounded-2xl p-8 border border-slate-200 space-y-8">

        <h2 class="text-2xl font-bold text-slate-800">1. Penerimaan Syarat</h2>
        <p class="text-slate-600 leading-relaxed">
          Dengan menggunakan platform ini, kamu dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang berlaku. 
          Jika tidak setuju, silakan berhenti menggunakan layanan kami.
        </p>

        <h2 class="text-2xl font-bold text-slate-800">2. Kewajiban Pengguna</h2>
        <ul class="list-disc ml-6 text-slate-600 leading-relaxed space-y-2">
          <li>Memberikan informasi yang benar dan dapat dipertanggungjawabkan.</li>
          <li>Tidak mengunggah konten ilegal, berbahaya, atau melanggar hak cipta.</li>
          <li>Menjaga komunikasi tetap sopan dengan pengguna lain.</li>
          <li>Tidak melakukan penipuan atau manipulasi transaksi.</li>
        </ul>

        <h2 class="text-2xl font-bold text-slate-800">3. Larangan Penggunaan</h2>
        <p class="text-slate-600 leading-relaxed">
          Pengguna dilarang menggunakan platform ini untuk aktivitas yang melanggar hukum, termasuk tetapi tidak terbatas pada:
        </p>
        <ul class="list-disc ml-6 text-slate-600 leading-relaxed space-y-2">
          <li>Perdagangan barang terlarang.</li>
          <li>Penyalahgunaan data pribadi pengguna lain.</li>
          <li>Spam, phishing, atau aktivitas merugikan lainnya.</li>
        </ul>

        <h2 class="text-2xl font-bold text-slate-800">4. Ketentuan Transaksi</h2>
        <p class="text-slate-600 leading-relaxed">
          Setiap transaksi (jual, tukar, atau donasi buku) merupakan tanggung jawab kedua belah pihak. 
          Platform hanya menyediakan fasilitas perantara.
        </p>

        <h2 class="text-2xl font-bold text-slate-800">5. Hak Cipta & Konten</h2>
        <p class="text-slate-600 leading-relaxed">
          Semua konten milik pengguna tetap menjadi hak pengguna, namun platform berhak menampilkan 
          dan menggunakan media tersebut untuk keperluan operasional.
        </p>

        <h2 class="text-2xl font-bold text-slate-800">6. Pembatasan Tanggung Jawab</h2>
        <p class="text-slate-600 leading-relaxed">
          Kami tidak bertanggung jawab atas kerusakan atau kehilangan yang muncul akibat 
          transaksi antar pengguna atau penggunaan layanan ini.
        </p>

        <h2 class="text-2xl font-bold text-slate-800">7. Perubahan Syarat & Ketentuan</h2>
        <p class="text-slate-600 leading-relaxed">
          Platform berhak mengubah syarat & ketentuan kapan pun dengan atau tanpa pemberitahuan. 
          Pengguna disarankan untuk memeriksa halaman ini secara berkala.
        </p>

        <!-- BUTTON -->
        <div class="pt-6 text-center">
          <a 
            href="{{ route('index') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full shadow font-medium"
          >
            Kembali ke Beranda
          </a>
        </div>

      </div>

    </div>
  </section>

</body>
</html>
