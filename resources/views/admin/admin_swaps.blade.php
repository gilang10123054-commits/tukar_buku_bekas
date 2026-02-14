@extends('app.app_admin')

@section('title', 'Transaksi Tukar')

@section('content')

<div class="flex-1 p-8 bg-slate-100 min-h-screen">

    <h1 class="text-3xl font-bold text-slate-800 mb-6">Daftar Transaksi Tukar</h1>

    <div class="bg-white rounded-2xl shadow border border-slate-200 p-8">

        <!-- Filter -->
        <form method="GET" action="{{ route('admin_swaps') }}" class="flex justify-end mb-6">
            <select name="status" class="px-4 py-2 border rounded-lg" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr class="border-b">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">User A</th>
                        <th class="py-3 px-4">User B</th>
                        <th class="py-3 px-4">Buku A</th>
                        <th class="py-3 px-4">Buku B</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <tbody>
                    @forelse($trades as $index => $trade)
                    <tr class="border-b hover:bg-slate-50">
                        <td class="py-3 px-4">{{ $trades->firstItem() + $index }}</td>
                        <td class="py-3 px-4">{{ $trade->user->name ?? 'User A Terhapus' }}</td>
                        <td class="py-3 px-4">{{ $trade->book->user->name ?? 'User B Terhapus' }}</td>
                        <td class="py-3 px-4">{{ Str::limit($trade->userBook->judul ?? 'Buku A Terhapus', 20) }}</td>
                        <td class="py-3 px-4">{{ Str::limit($trade->book->judul ?? 'Buku B Terhapus', 20) }}</td>
                        <td class="py-3 px-4">
                            @php
                                $statusColor = match($trade->status) {
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'diterima' => 'bg-green-100 text-green-700',
                                    'ditolak' => 'bg-red-100 text-red-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <span class="px-3 py-1 {{ $statusColor }} text-xs rounded-full">
                                {{ ucfirst($trade->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <button
                                onclick='openDetailModal(@json($trade))'
                                class="px-3 py-1 bg-blue-600 text-white rounded-lg text-sm transition hover:bg-blue-700">
                                Detail
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-6 text-center text-slate-500">
                            Tidak ada transaksi ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="mt-6">
             {{ $trades->links() }}
        </div>

    </div>

</div>

@endsection

{{-- ======================================================== --}}
{{-- MODAL DETAIL TRANSAKSI --}}
{{-- ======================================================== --}}
<div id="modalDetail" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 px-4">
    <div class="bg-white w-full max-w-lg p-6 rounded-xl shadow-lg">
        <h2 class="text-xl font-semibold mb-4">Detail Transaksi Tukar</h2>

        <div class="space-y-3 text-sm text-slate-700">
            <p><span class="font-semibold w-24 inline-block">User A (Pengaju):</span> <span id="detailUserA"></span></p>
            <p><span class="font-semibold w-24 inline-block">User B (Pemilik):</span> <span id="detailUserB"></span></p>
            <div class="border-t my-2 border-dashed"></div>
            <p><span class="font-semibold w-24 inline-block">Buku A:</span> <span id="detailBukuA"></span></p>
            <p><span class="font-semibold w-24 inline-block">Buku B:</span> <span id="detailBukuB"></span></p>
            <div class="border-t my-2 border-dashed"></div>
            <p><span class="font-semibold w-24 inline-block">Pesan:</span> <span id="detailPesan" class="italic text-gray-500"></span></p>
            <p><span class="font-semibold w-24 inline-block">Lokasi:</span> <span id="detailLokasi"></span></p>
            <p><span class="font-semibold w-24 inline-block">Status:</span> <span id="detailStatus" class="font-bold"></span></p>
        </div>

        <div class="mt-6 flex gap-3">
             <!-- Tombol Hapus -->
             <form id="deleteForm" method="POST" action="" class="w-full" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-xl transition">
                    Hapus Transaksi
                </button>
            </form>

            <button onclick="closeDetailModal()" class="w-full bg-slate-200 hover:bg-slate-300 text-slate-800 py-2 rounded-xl transition">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- ======================================================== --}}
{{-- SCRIPT OPEN/CLOSE MODAL --}}
{{-- ======================================================== --}}
<script>
    function openDetailModal(trade) {
        document.getElementById('detailUserA').innerText = trade.user ? trade.user.name : 'User A Terhapus';
        document.getElementById('detailUserB').innerText = trade.book && trade.book.user ? trade.book.user.name : 'User B Terhapus';
        document.getElementById('detailBukuA').innerText = trade.user_book ? trade.user_book.judul : 'Buku A Terhapus';
        document.getElementById('detailBukuB').innerText = trade.book ? trade.book.judul : 'Buku B Terhapus';
        document.getElementById('detailPesan').innerText = trade.pesan || '-';
        document.getElementById('detailLokasi').innerText = trade.lokasi || '-';
        document.getElementById('detailStatus').innerText = trade.status.charAt(0).toUpperCase() + trade.status.slice(1);

        // Set action delete
        const deleteForm = document.getElementById('deleteForm');
        let deleteUrl = "{{ route('admin.swaps.delete', ':id') }}";
        deleteUrl = deleteUrl.replace(':id', trade.id);
        deleteForm.action = deleteUrl;

        document.getElementById('modalDetail').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('modalDetail').classList.add('hidden');
    }
</script>
