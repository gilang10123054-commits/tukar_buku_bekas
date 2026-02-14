@extends('app.app_admin')

@section('title', 'Pengaturan')

@section('content')

<div class="flex-1 p-8 bg-slate-100 min-h-screen">

    <h1 class="text-3xl font-bold text-slate-800 mb-6">Pengaturan Sistem</h1>

    <div class="bg-white rounded-2xl shadow border border-slate-200 p-8 space-y-8">

        <!-- Ganti Logo -->
        <div>
            <label class="block font-medium text-slate-700 mb-2">Logo Website</label>
            <input type="file" class="border px-4 py-2 rounded-lg">
        </div>

        <!-- Nama Website -->
        <div>
            <label class="block font-medium text-slate-700 mb-2">Nama Website</label>
            <input type="text" class="w-full border px-4 py-3 rounded-lg" placeholder="Masukkan nama website...">
        </div>

        <!-- Warna Tema -->
        <div>
            <label class="block font-medium text-slate-700 mb-2">Tema Warna</label>
            <select class="w-full border px-4 py-3 rounded-lg">
                <option>Default (Biru)</option>
                <option>Hijau</option>
                <option>Ungu</option>
                <option>Merah</option>
            </select>
        </div>

        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl">
            Simpan Pengaturan
        </button>

    </div>

</div>

@endsection
