@extends('app.app_after')

@section('title', 'Informasi Akun')

@section('content')
<div class="min-h-screen p-4 sm:p-6 lg:p-10 bg-slate-100">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg p-6 sm:p-8 border border-slate-200">
        <div class="flex flex-col md:flex-row gap-6 md:items-center">
            <div class="flex justify-center md:block">
                <img src="{{ $user->profile_photo_url ?? 'https://via.placeholder.com/150' }}" class="w-28 h-28 sm:w-32 sm:h-32 rounded-full object-cover border shadow-md" alt="Foto Profil">
            </div>

            <div class="flex-1 text-center md:text-left">
                <h1 class="text-3xl font-bold text-slate-900">{{ $user->name }}</h1>
                <p class="text-slate-600 mt-1">Anggota sejak: {{ $user->created_at->translatedFormat('F Y') }}</p>

                <div class="flex flex-col sm:flex-row gap-3 mt-5 justify-center md:justify-start">
                    <a href="javascript:void(0)" onclick="openEditPopup()" class="w-full sm:w-auto">
                        <button class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                            Edit Profil
                        </button>
                    </a>


                    <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                        @csrf
                        <button class="w-full sm:w-auto px-5 py-2.5 bg-red-600 text-white rounded-lg shadow hover:bg-red-700">Keluar</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="my-10 border-t border-slate-200"></div>

        <h2 class="text-xl font-semibold text-slate-900 mb-4">Statistik Akun</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="p-5 bg-slate-50 rounded-xl border flex flex-col items-center shadow-sm">
                <h3 class="text-3xl font-bold text-slate-800">{{ $totalBooks }}</h3>
                <p class="text-slate-500 text-sm mt-1">Buku Terdaftar</p>
            </div>

            <div class="p-5 bg-slate-50 rounded-xl border flex flex-col items-center shadow-sm">
                <h3 class="text-3xl font-bold text-slate-800">{{ $totalWishlist }}</h3>
                <p class="text-slate-500 text-sm mt-1">Wishlist</p>
            </div>

            <div class="p-5 bg-slate-50 rounded-xl border flex flex-col items-center shadow-sm">
                <h3 class="text-3xl font-bold text-slate-800">{{ $totalSwapSuccess }}</h3>
                <p class="text-slate-500 text-sm mt-1">Tukar Berhasil</p>
            </div>
        </div>

        <div class="my-10 border-t border-slate-200"></div>

        <h2 class="text-xl font-semibold text-slate-900">Informasi Kontak</h2>
        <div class="mt-5 space-y-4">
            <div class="flex justify-between text-sm sm:text-base">
                <span class="text-slate-600">Email</span>
                <span class="font-medium">{{ $user->email }}</span>
            </div>

            <div class="flex justify-between text-sm sm:text-base">
                <span class="text-slate-600">Wilayah</span>
                <span class="font-medium">{{ $user->region ?? '-' }}</span>
            </div>

            <div class="flex justify-between text-sm sm:text-base">
                <span class="text-slate-600">Nomor Telphone</span>
                <span class="font-medium">{{ $user->no_phone ?? '-' }}</span>
            </div>
        </div>

        <div class="my-10 border-t border-slate-200"></div>

        <h2 class="text-xl font-semibold text-slate-900">Pengaturan Akun</h2>
        <div class="mt-5 space-y-3">
            <a href="{{ route('update_password.edit') }}" 
               class="flex items-center justify-between p-4 border rounded-xl hover:bg-slate-50 transition">
                <span>🔐 Ubah Password</span>
            </a>

            <a href="{{ route('library') }}" class="flex items-center justify-between p-4 border rounded-xl hover:bg-slate-50 transition">
                <span>📚 Kelola Buku Saya</span>
            </a>

            <a onclick="openSidebar('sidebarWishlist')" class="flex items-center justify-between p-4 border rounded-xl hover:bg-slate-50 transition">
                <span>💙 Lihat Wishlist</span>
            </a>
        </div>
    </div>
</div>

<!-- POPUP EDIT PROFIL -->
<div id="editPopup"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm px-4">
    
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-6 relative">
        
        <!-- Tombol Close -->
        <button onclick="closeEditPopup()" 
                class="absolute top-3 right-3 text-slate-500 hover:text-slate-700 text-xl">
            ✕
        </button>

        <h2 class="text-2xl font-bold text-slate-900 mb-5">Edit Profil</h2>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="font-medium text-slate-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ $user->name }}"
                       class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="{{ $user->email }}"
                       class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="font-medium text-slate-700">Lokasi</label>
                <input type="text" name="region" value="{{ $user->region }}"
                       class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="font-medium text-slate-700">No Telphone</label>
                <input type="text" name="no_phone" value="{{ $user->no_phone }}"
                       class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="font-medium text-slate-700">Foto Profil</label>
                <input type="file" name="profile_photo"
                       class="mt-1 w-full px-4 py-2 border rounded-lg">
            </div>

            <button class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </form>

    </div>
</div>

<script>
function openEditPopup() {
    document.getElementById('editPopup').classList.remove('hidden');
}

function closeEditPopup() {
    document.getElementById('editPopup').classList.add('hidden');
}
</script>

@endsection
