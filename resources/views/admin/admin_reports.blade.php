@extends('app.app_admin')

@section('title', 'Laporan')

@section('content')

<div class="flex-1 p-8 bg-slate-100 min-h-screen">

    <h1 class="text-3xl font-bold text-slate-800 mb-6">Laporan Masalah</h1>

    <div class="bg-white rounded-2xl shadow border border-slate-200 p-8">

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr class="border-b">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Pelapor</th>
                        <th class="py-3 px-4">Terlapor</th>
                        <th class="py-3 px-4">Tipe Laporan</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($reports as $index => $report)
                    <tr class="border-b hover:bg-slate-50">
                        <td class="py-3 px-4">{{ $reports->firstItem() + $index }}</td>
                        <td class="py-3 px-4">{{ $report->user->name ?? 'Guest/Deleted' }}</td>
                        <td class="py-3 px-4">{{ $report->reportedUser->name ?? '-' }}</td>
                        <td class="py-3 px-4">{{ $report->subject }}</td>
                        <td class="py-3 px-4">{{ $report->created_at->format('d/m/Y') }}</td>
                        <td class="py-3 px-4">
                            <button
                                onclick="openDetailModal(
                                    '{{ $report->id }}',
                                    '{{ $report->user->name ?? 'Guest' }}',
                                    '{{ $report->reportedUser->name ?? '-' }}',
                                    '{{ $report->subject }}',
                                    '{{ $report->created_at->format('d/m/Y') }}',
                                    '{{ addslashes($report->description) }}'
                                )"
                                class="px-3 py-1 bg-blue-600 text-white rounded-lg text-sm">
                                Detail
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500">
                            Belum ada laporan masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $reports->links() }}
        </div>

    </div>

</div>

@endsection

{{-- ========================================================= --}}
{{-- MODAL DETAIL LAPORAN --}}
{{-- ========================================================= --}}
<div id="modalDetail" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-lg p-6 rounded-xl shadow-xl">
        
        <h2 class="text-xl font-semibold mb-4">Detail Laporan</h2>

        <div class="space-y-2 text-sm">
            <p><strong>No Laporan:</strong> <span id="detailNo"></span></p>
            <p><strong>Pelapor:</strong> <span id="detailPelapor"></span></p>
            <p><strong>Terlapor:</strong> <span id="detailTerlapor"></span></p>
            <p><strong>Tipe Laporan:</strong> <span id="detailTipe"></span></p>
            <p><strong>Tanggal:</strong> <span id="detailTanggal"></span></p>

            <p class="mt-3"><strong>Deskripsi:</strong></p>
            <p id="detailDeskripsi" class="bg-slate-100 p-3 rounded-lg text-sm"></p>
        </div>

        <div class="flex justify-end mt-6">
            <button onclick="closeDetailModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                Tutup
            </button>
        </div>

    </div>
</div>

{{-- ========================================================= --}}
{{-- SCRIPT OPEN/CLOSE MODAL --}}
{{-- ========================================================= --}}
<script>
    function openDetailModal(no, pelapor, terlapor, tipe, tanggal, deskripsi) {
        document.getElementById('detailNo').innerText = no;
        document.getElementById('detailPelapor').innerText = pelapor;
        document.getElementById('detailTerlapor').innerText = terlapor;
        document.getElementById('detailTipe').innerText = tipe;
        document.getElementById('detailTanggal').innerText = tanggal;
        document.getElementById('detailDeskripsi').innerText = deskripsi;

        document.getElementById('modalDetail').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('modalDetail').classList.add('hidden');
    }
</script>
