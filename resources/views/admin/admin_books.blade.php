@extends('app.app_admin')

@section('title', 'Daftar Buku')

@section('content')

<div class="flex-1 p-8 bg-slate-100 min-h-screen">

    <h1 class="text-3xl font-bold text-slate-800 mb-6">Daftar Buku Terdaftar</h1>

    <div class="bg-white rounded-2xl shadow border border-slate-200 p-8">

        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin_books') }}" class="flex justify-between items-center mb-6">
            <input 
                type="text" 
                name="search"
                value="{{ request('search') }}"
                class="px-4 py-2 border rounded-lg w-1/3" 
                placeholder="Cari judul atau penulis..."
            >
            <div class="flex gap-2">
                <select name="kategori" class="px-4 py-2 border rounded-lg" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->kategori }}" {{ request('kategori') == $k->kategori ? 'selected' : '' }}>
                            {{ $k->kategori }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Cari</button>
            </div>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr class="border-b">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Judul</th>
                        <th class="py-3 px-4">Penulis</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Pemilik</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($books as $index => $book)
                    <tr class="border-b hover:bg-slate-50">
                        <td class="py-3 px-4">{{ $books->firstItem() + $index }}</td>
                        <td class="py-3 px-4">{{ $book->judul }}</td>
                        <td class="py-3 px-4">{{ $book->penulis }}</td>
                        <td class="py-3 px-4">{{Str::limit($book->kategori, 20)}}</td>
                        <td class="py-3 px-4">{{ $book->user->name ?? 'User Terhapus' }}</td>
                        <td class="py-3 px-4">
                            <span class="px-3 py-1 text-xs rounded-full {{ $book->status == 'tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($book->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <!-- Tombol Detail -->
                            <button 
                                onclick='openDetailModal(@json($book))'
                                class="px-3 py-1 bg-blue-600 text-white rounded-lg text-sm transition hover:bg-blue-700">
                                Detail
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-6 text-center text-slate-500">
                            Tidak ada buku ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $books->links() }}
        </div>

    </div>

</div>


<!-- ========================== -->
<!--           MODAL            -->
<!-- ========================== -->

<div id="detailModal" class="fixed inset-0 backdrop-blur-sm bg-white/10 hidden items-center justify-center z-50">
    <div class="bg-white w-96 p-6 rounded-2xl shadow-xl relative">

    <div class="bg-white w-96 p-6 rounded-2xl shadow-xl relative">

        <h2 class="text-xl font-bold mb-4">Detail Buku</h2>

        <div class="space-y-3 text-sm text-slate-700">
            <div class="w-full h-48 mb-4 bg-slate-100 rounded-lg overflow-hidden flex items-center justify-center">
                 <img id="modalGambar" src="" alt="Cover Buku" class="h-full object-contain">
            </div>

            <p><span class="font-semibold block">Judul:</span> <span id="modalJudul"></span></p>
            <p><span class="font-semibold block">Penulis:</span> <span id="modalPenulis"></span></p>
            <p><span class="font-semibold block">Kategori:</span> <span id="modalKategori"></span></p>
            <p><span class="font-semibold block">Kondisi:</span> <span id="modalKondisi"></span></p>
            <p><span class="font-semibold block">Pemilik:</span> <span id="modalPemilik"></span></p>
            <p><span class="font-semibold block">Deskripsi:</span> <span id="modalDeskripsi" class="italic text-gray-500"></span></p>
        </div>

        <div class="mt-6 flex gap-3">
             <!-- Tombol Hapus -->
             <form id="deleteForm" method="POST" action="" class="w-full" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-xl transition">
                    Hapus Buku
                </button>
            </form>

            <!-- Tombol Tutup -->
            <button onclick="closeModal()" 
                    class="w-full bg-slate-200 hover:bg-slate-300 text-slate-800 py-2 rounded-xl transition">
                Tutup
            </button>
        </div>

        <!-- Icon Close (X) -->
        <span onclick="closeModal()" 
              class="absolute top-2 right-3 text-xl cursor-pointer text-slate-400 hover:text-slate-600">&times;</span>
    </div>
</div>


<!-- ========================== -->
<!--      MODAL SCRIPT          -->
<!-- ========================== -->

<script>
    function openDetailModal(book) {
        document.getElementById('modalJudul').innerText = book.judul;
        document.getElementById('modalPenulis').innerText = book.penulis;
        document.getElementById('modalKategori').innerText = book.kategori;
        document.getElementById('modalKondisi').innerText = book.kondisi;
        document.getElementById('modalPemilik').innerText = book.user ? book.user.name : 'User Tidak Ditemukan';
        document.getElementById('modalDeskripsi').innerText = book.deskripsi;
        
        // Handle Gambar
        const imgElement = document.getElementById('modalGambar');
        if (book.gambar) {
            imgElement.src = "{{ asset('storage') }}" + "/" + book.gambar;
            imgElement.classList.remove('hidden');
        } else {
             imgElement.src = "{{ asset('img/placeholder.png') }}";
        }

        // Set action form delete dengan ID buku yang benar
        const deleteForm = document.getElementById('deleteForm');
        // Pastikan route 'admin.books.delete' sudah didefinisikan di web.php:
        // Route::delete('admin_books/{id}', [AdminBookController::class, 'destroy'])->name('admin.books.delete');
        
        // Kita replace string 'ID_PLACEHOLDER' atau cukup set action attribute secara langsung
        // Cara paling aman dengan url helper JS atau replace string manual:
        let deleteUrl = "{{ route('admin.books.delete', ':id') }}";
        deleteUrl = deleteUrl.replace(':id', book.id);
        deleteForm.action = deleteUrl;

        let modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        let modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>

@endsection
