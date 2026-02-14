@extends('app.app_admin')

@section('title', 'Dashboard Admin')

@section('content')

<!-- MAIN CONTENT WRAPPER -->
<div class="flex-1 p-8 bg-slate-100 min-h-screen">

    <!-- HEADER SECTION -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Dashboard Admin</h1>
        <p class="text-slate-500 mt-1">Selamat datang kembali, Admin 👋</p>
    </div>

    <!-- STAT CARDS -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

        <div class="bg-white p-6 rounded-2xl shadow border border-slate-200">
            <p class="text-sm text-slate-500">Total Pengguna</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalUsers }}</h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow border border-slate-200">
            <p class="text-sm text-slate-500">Total Buku Terdaftar</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalBooks }}</h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow border border-slate-200">
            <p class="text-sm text-slate-500">Request Penukaran Aktif</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-2">{{ $activeTrades }}</h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow border border-slate-200">
            <p class="text-sm text-slate-500">Laporan Masalah</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalReports }}</h2>
        </div>

    </div>

    <!-- DATA TABLE -->
    <div class="bg-white rounded-2xl shadow border border-slate-200 p-8 mb-10">
        <h2 class="text-xl font-bold text-slate-800 mb-4">Request Penukaran Terbaru</h2>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b bg-slate-50">
                        <th class="py-3 px-4 text-sm font-semibold">No</th>
                        <th class="py-3 px-4 text-sm font-semibold">Pengguna</th>
                        <th class="py-3 px-4 text-sm font-semibold">Buku A</th>
                        <th class="py-3 px-4 text-sm font-semibold">Buku B</th>
                        <th class="py-3 px-4 text-sm font-semibold">Status</th>
                        <th class="py-3 px-4 text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentTrades as $index => $trade)
                    <tr class="border-b hover:bg-slate-50">
                        <td class="py-3 px-4">{{ $index + 1 }}</td>
                        <td class="py-3 px-4">{{ $trade->user->name ?? 'User Hapus' }}</td>
                        {{-- Buku A: Milik Pengaju (Ditawarkan) --}}
                        <td class="py-3 px-4">{{ $trade->userBook->judul ?? '-' }}</td>
                        {{-- Buku B: Target (Diminta) --}}
                        <td class="py-3 px-4">{{ $trade->book->judul ?? '-' }}</td>
                        <td class="py-3 px-4">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'diterima' => 'bg-green-100 text-green-700',
                                    'ditolak' => 'bg-red-100 text-red-700',
                                ];
                                $colorClass = $statusColors[$trade->status] ?? 'bg-gray-100 text-gray-700';
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs {{ $colorClass }}">
                                {{ ucfirst($trade->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <button onclick="openModal(this)"
                                data-user="{{ $trade->user->name ?? '-' }}"
                                data-city="{{ $trade->user->region ?? '-' }}"
                                data-book-offer="{{ $trade->userBook->judul ?? '-' }}"
                                data-target-user="{{ $trade->book->user->name ?? '-' }}"
                                data-status="{{ ucfirst($trade->status) }}"
                                class="px-3 py-1 bg-blue-600 text-white rounded-lg text-sm cursor-pointer hover:bg-blue-700 transition">
                                Detail
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-slate-500">Belum ada request penukaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- CHART PLACEHOLDER -->
    <div class="bg-white rounded-2xl shadow border border-slate-200 p-8">
        <h2 class="text-xl font-bold text-slate-800 mb-4">Aktivitas Pengguna</h2>

        <div class="w-full h-64 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400">
            Grafik aktivitas (placeholder)
        </div>
    </div>

</div>


<!-- MODAL DETAIL -->
<div id="modalDetail" 
     class="fixed inset-0 bg-slate-900/20 backdrop-blur-md 
     flex items-center justify-center px-4 hidden z-50">


    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-6 animate-fadeIn">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-slate-800">Detail Penukaran</h2>
            <button onclick="closeModal()" class="text-slate-500 hover:text-slate-700 text-xl font-bold">×</button>
        </div>

        <!-- CONTENT -->
        <div class="space-y-4">

            <!-- USER INFO -->
            <div class="flex items-start gap-3">
                <div class="w-12 h-12 bg-slate-200 rounded-full flex items-center justify-center text-lg">👤</div>
                <div>
                    <p id="modalUser" class="font-semibold text-slate-800">-</p>
                    <p id="modalCity" class="text-slate-500 text-sm">Kota: -</p>
                </div>
            </div>

            <div class="p-4 bg-slate-50 border rounded-xl">
                <p class="text-sm text-slate-500 mb-1">Buku Ditawarkan (Milik Pengguna):</p>
                <p id="modalBookOffer" class="font-semibold text-slate-800">-</p>
            </div>

            <div class="p-4 bg-slate-50 border rounded-xl">
                <p class="text-sm text-slate-500 mb-1">Target Pengguna (Pemilik Buku Diminta):</p>
                <p id="modalTargetUser" class="font-semibold text-slate-800">-</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Status Penukaran:</p>
                <span id="modalStatus" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-semibold">-</span>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-6">
            <button onclick="closeModal()" class="px-4 py-2 rounded-lg border text-slate-700 hover:bg-slate-100">
                Tutup
            </button>
            {{-- Tombol aksi bisa ditambahkan nanti jika perlu --}}
        </div>

    </div>
</div>



<!-- JS UNTUK MODAL -->
<script>
function openModal(btn) {
    if(btn) {
        document.getElementById('modalUser').innerText = btn.getAttribute('data-user');
        document.getElementById('modalCity').innerText = 'Kota: ' + btn.getAttribute('data-city');
        document.getElementById('modalBookOffer').innerText = btn.getAttribute('data-book-offer');
        document.getElementById('modalTargetUser').innerText = btn.getAttribute('data-target-user');
        document.getElementById('modalStatus').innerText = btn.getAttribute('data-status');
    }
    document.getElementById('modalDetail').classList.remove('hidden');
}
function closeModal() {
    document.getElementById('modalDetail').classList.add('hidden');
}
</script>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to   { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
    animation: fadeIn 0.2s ease-out;
}
</style>

@endsection
