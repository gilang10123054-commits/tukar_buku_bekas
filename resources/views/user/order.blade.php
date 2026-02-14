@extends('app.app_after')

@section('title', 'Pengajuan Tukar Buku')

@section('content')
<div class="flex-1 p-6 bg-slate-50 min-h-screen">

    <section class="max-w-6xl mx-auto">

        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-8 text-center">
            Pengajuan Penukaran Masuk 📩
        </h1>

        @if(session('success'))
            <div class="mb-6 text-green-700 bg-green-100 px-4 py-3 rounded-lg shadow-sm border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if($requests->isEmpty())
            <div class="text-center py-20">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076503.png"
                     class="w-28 mx-auto opacity-70 mb-4">
                <p class="text-slate-600 text-lg">Belum ada pengajuan tukar buku.</p>
            </div>
        @else

        <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3">

            @foreach($requests as $req)
            <div class="bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden hover:shadow-lg transition">

                {{-- Header Buku --}}
                <div class="bg-blue-600 text-white px-4 py-3">
                    <p class="font-semibold text-lg">Pengajuan Tukar Buku</p>

                    <span class="text-xs px-2 py-1 rounded bg-white/20">
                        Dari: {{ $req->user->name }}
                    </span>
                </div>

                <div class="p-4 flex flex-col gap-4">

                    {{-- Buku saya --}}
                    <div class="p-3 bg-slate-100 rounded-xl border border-slate-200">
                        <p class="font-semibold text-slate-800 mb-1">Buku Saya</p>

                        <p class="text-sm font-medium">{{ $req->book->judul }}</p>
                        <p class="text-xs text-slate-500">Penulis: {{ $req->book->penulis }}</p>
                    </div>

                    {{-- Buku pengaju --}}
                    <div class="p-3 bg-blue-50 rounded-xl border border-blue-200">
                        <p class="font-semibold text-slate-800 mb-1">Buku Pengaju</p>

                        <p class="text-sm font-medium">{{ $req->userBook->judul }}</p>
                        <p class="text-xs text-slate-500">Penulis: {{ $req->userBook->penulis }}</p>

                        @if($req->pesan)
                            <p class="mt-2 text-xs bg-white border border-blue-200 p-2 rounded text-slate-600">
                                <span class="font-semibold">Pesan:</span> {{ $req->pesan }}
                            </p>
                        @endif
                    </div>

                    {{-- Status badge --}}
                    <div>
                        @if($req->status == 'pending')
                            <span class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">
                                ⏳ Pending
                            </span>
                        @elseif($req->status == 'diterima')
                            <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                ✔️ Diterima
                            </span>
                        @else
                            <span class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-full">
                                ❌ Ditolak
                            </span>
                        @endif
                    </div>

                    {{-- Tombol aksi --}}
                    @if($req->status == 'pending')
                    <div class="flex gap-2 mt-2">

                        <form action="{{ route('trade.updateStatus', $req->id) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="status" value="diterima">
                            <button class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow">
                                Terima ✔️
                            </button>
                        </form>

                        <form action="{{ route('trade.updateStatus', $req->id) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="status" value="ditolak">
                            <button class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 shadow">
                                Tolak ✖️
                            </button>
                        </form>

                    </div>
                    @endif

                </div>
            </div>
            @endforeach

        </div>
        @endif

    </section>

</div>
@endsection
