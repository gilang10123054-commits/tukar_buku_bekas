@extends('app.app_after')

@section('title', 'Tukar Buku')

@section('content')

<!-- HEADER SECTION -->
<section class="bg-blue-600 py-16 text-white">
  <div class="max-w-3xl mx-auto px-6 text-center">
    <h1 class="text-4xl font-bold mb-3">Tukar Buku Bekasmu</h1>
    <p class="text-blue-100 text-lg">
      Unggah buku yang ingin kamu tukar atau jual, lalu temukan orang yang cocok dengan preferensimu 📚✨
    </p>
  </div>
</section>

<!-- FORM SECTION -->
<section class="py-16 bg-slate-50">
  <div class="max-w-4xl mx-auto px-6">

    <div class="bg-white shadow-lg rounded-2xl p-8 border border-slate-200">

      <h2 class="text-2xl font-semibold text-slate-800 mb-6 text-center">
        Formulir Penukaran Buku
      </h2>

      @if(session('success'))
          <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
              {{ session('success') }}
          </div>
      @endif

      @if ($errors->any())
          <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
              <ul class="list-disc list-inside">
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif

      <form action="{{ route('swap.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">

        @csrf

        <!-- UPLOAD FOTO -->
        <div>
          <label class="block font-medium text-slate-700 mb-2">Upload Foto Buku</label>

          <div class="flex flex-col md:flex-row items-center gap-6">
            <img 
              id="previewImage" 
              src="{{ asset('img/placeholder.png') }}"
              class="w-40 h-52 object-cover rounded-lg border border-slate-300"
            >

            <input 
              type="file" 
              name="gambar" 
              accept="image/*"
              onchange="preview(event)"
              class="w-full md:w-auto border border-slate-300 rounded-lg px-4 py-2"
            >
          </div>
        </div>

        <!-- JUDUL BUKU -->
        <div>
          <label class="block font-medium text-slate-700 mb-2">Judul Buku</label>
          <input 
            type="text" 
            name="judul" 
            value="{{ old('judul') }}"
            class="w-full border @error('judul') border-red-500 @else border-slate-300 @enderror rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
            placeholder="Contoh: Laskar Pelangi"
          >
          @error('judul')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- PENULIS -->
        <div>
          <label class="block font-medium text-slate-700 mb-2">Penulis</label>
          <input 
            type="text" 
            name="penulis" 
            value="{{ old('penulis') }}"
            class="w-full border @error('penulis') border-red-500 @else border-slate-300 @enderror rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
            placeholder="Contoh: Andrea Hirata"
          >
          @error('penulis')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- WILAYAH PER KOTA -->
        <div>
          <label class="block font-medium text-slate-700 mb-2">Wilayah (Kota)</label>
          <select 
            name="kota"
            class="w-full border @error('kota') border-red-500 @else border-slate-300 @enderror rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500"
          >
            <option value="" disabled selected>Pilih kota</option>

            @foreach(['Jakarta', 'Bekasi', 'Depok', 'Tangerang', 'Bandung', 'Semarang', 'Surabaya', 'Malang', 'Medan', 'Palembang', 'Pekanbaru', 'Makassar', 'Denpasar', 'Lombok', 'Balikpapan', 'Samarinda'] as $city)
                <option value="{{ $city }}" {{ old('kota') == $city ? 'selected' : '' }}>{{ $city }}</option>
            @endforeach
          </select>
          @error('kota')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- KATEGORI -->
        <div>
          <label class="block font-medium text-slate-700 mb-2">Kategori</label>
          <select 
            name="kategori"
            class="w-full border @error('kategori') border-red-500 @else border-slate-300 @enderror rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500"
          >
            <option value="" disabled selected>Pilih kategori</option>
            @foreach(['Agama & Spiritual', 'Fiksi', 'Non-Fiksi', 'Pendidikan', 'Anak-Anak', 'Komik', 'Bisnis & Keuangan', 'Hobi & Gaya Hidup'] as $cat)
                <option value="{{ $cat }}" {{ old('kategori') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
          </select>
          @error('kategori')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- KONDISI BUKU -->
        <div>
          <label class="block font-medium text-slate-700 mb-2">Kondisi Buku</label>
          <select 
            name="kondisi"
            class="w-full border @error('kondisi') border-red-500 @else border-slate-300 @enderror rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500"
          >
            <option value="" disabled selected>Pilih kondisi</option>
            @foreach(['Baru', 'Baik', 'Cukup', 'Kurang Baik'] as $cond)
                <option value="{{ $cond }}" {{ old('kondisi') == $cond ? 'selected' : '' }}>{{ $cond }}</option>
            @endforeach
          </select>
          @error('kondisi')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- JUMLAH BUKU (INPUT BARU) -->
        <div>
          <label class="block font-medium text-slate-700 mb-2">Jumlah Buku</label>
          <input 
            type="number"
            name="jumlah"
            min="1"
            value="{{ old('jumlah') }}"
            class="w-full border @error('jumlah') border-red-500 @else border-slate-300 @enderror rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
            placeholder="Masukkan jumlah buku (contoh: 1)"
          >
          @error('jumlah')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- JENIS TRANSAKSI -->
        <div>
          <label class="block font-medium text-slate-700 mb-2">Jenis Transaksi</label>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <label class="flex items-center gap-3 border border-slate-300 px-4 py-3 rounded-xl cursor-pointer hover:bg-slate-100">
              <input type="radio" name="tipe" value="tukar" {{ old('tipe') == 'tukar' || old('tipe') === null ? 'checked' : '' }}>
              <span>Tukar Buku</span>
            </label>
          </div>
          @error('tipe')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- DESKRIPSI -->
        <div>
          <label class="block font-medium text-slate-700 mb-2">Deskripsi Buku</label>
          <textarea 
            name="deskripsi"
            rows="4"
            class="w-full border @error('deskripsi') border-red-500 @else border-slate-300 @enderror rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500"
            placeholder="Ceritakan sedikit tentang kondisi fisik dan isi buku..."
          >{{ old('deskripsi') }}</textarea>
          @error('deskripsi')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- BUTTON -->
        <div class="pt-4">
          <button 
            type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded-full font-medium hover:bg-blue-700 transition"
          >
            Kirim Buku
          </button>
        </div>

      </form>

    </div>

  </div>
</section>

<!-- SCRIPT PREVIEW GAMBAR -->
<script>
function preview(event) {
  const reader = new FileReader();
  reader.onload = function(){
    document.getElementById('previewImage').src = reader.result;
  };
  reader.readAsDataURL(event.target.files[0]);
}
</script>

@endsection
