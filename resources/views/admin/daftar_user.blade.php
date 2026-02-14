@extends('app.app_admin')

@section('title', 'Daftar Pengguna')

@section('content')

<div class="flex-1 p-8 bg-slate-100 min-h-screen">

    <h1 class="text-3xl font-bold text-slate-800 mb-6">Daftar Pengguna</h1>

    <div class="bg-white rounded-2xl shadow border border-slate-200 p-8">

        <!-- Search -->
        <div class="flex justify-between items-center mb-6">
            <input type="text" class="px-4 py-2 border rounded-lg w-1/3" placeholder="Cari pengguna...">

            <!-- Button buka modal tambah -->
            <button onclick="openAddModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Tambah User</button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr class="border-b">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Wilayah</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $index => $user)
                    <tr class="border-b hover:bg-slate-50">
                        <td class="py-3 px-4">{{ $data['from'] ?? $index + 1 }}</td>
                        <td class="py-3 px-4">{{ $user->name }}</td>
                        <td class="py-3 px-4">{{ $user->email }}</td>
                        <td class="py-3 px-4">{{ $user->region ?? '-' }}</td>
                        <td class="py-3 px-4">
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-full">
                                Aktif
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <button onclick="openDetailModal('{{ $user->name }}', '{{ $user->email }}', '{{ $user->region ?? '-' }}')" class="px-3 py-1 bg-blue-600 text-white rounded-lg text-sm">Detail</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-slate-500">Tidak ada data pengguna.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>

    </div>

</div>

{{-- ---------------------------------------------------------- --}}
{{-- MODAL TAMBAH USER --}}
{{-- ---------------------------------------------------------- --}}
<div id="modalAdd" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white w-96 p-6 rounded-xl shadow-xl">
        <h2 class="text-xl font-semibold mb-4">Tambah User</h2>

        <form action="{{ route('daftar_user.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="block text-sm font-medium">Nama</label>
                <input type="text" name="name" required class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" required class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Password</label>
                <input type="text" name="password" required minlength="6" class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Wilayah</label>
                <input type="text" name="region" class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="flex justify-end mt-4">
                <button type="button" onclick="closeAddModal()" class="px-4 py-2 bg-gray-300 rounded-lg mr-2">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ---------------------------------------------------------- --}}
{{-- MODAL DETAIL USER --}}
{{-- ---------------------------------------------------------- --}}
<div id="modalDetail" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white w-96 p-6 rounded-xl shadow-xl">
        <h2 class="text-xl font-semibold mb-4">Detail User</h2>

        <p class="mb-2"><strong>Nama:</strong> <span id="detailNama"></span></p>
        <p class="mb-2"><strong>Email:</strong> <span id="detailEmail"></span></p>
        <p class="mb-2"><strong>Wilayah:</strong> <span id="detailWilayah"></span></p>

        <div class="flex justify-end mt-4">
            <button onclick="closeDetailModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Tutup</button>
        </div>
    </div>
</div>

{{-- ---------------------------------------------------------- --}}
{{-- SCRIPT OPEN/CLOSE MODAL --}}
{{-- ---------------------------------------------------------- --}}
<script>
    function openAddModal() {
        document.getElementById('modalAdd').classList.remove('hidden');
    }

    function closeAddModal() {
        document.getElementById('modalAdd').classList.add('hidden');
    }

    function openDetailModal(nama, email, wilayah) {
        document.getElementById('detailNama').innerText = nama;
        document.getElementById('detailEmail').innerText = email;
        document.getElementById('detailWilayah').innerText = wilayah;
        document.getElementById('modalDetail').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('modalDetail').classList.add('hidden');
    }
</script>

@endsection
