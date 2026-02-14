@extends('app.app_after')

@section('title', 'Ubah Password')

@section('content')
<div class="min-h-screen p-6 bg-slate-100 flex justify-center">
    <div class="bg-white w-full max-w-lg p-6 rounded-2xl shadow-lg border">

        <h1 class="text-2xl font-bold mb-4 text-slate-900">Ubah Password</h1>

        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-700 rounded-lg mb-3">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 bg-red-100 text-red-700 rounded-lg mb-3">
                <ul class="list-disc ms-4">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('update_password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="font-medium text-slate-700">Password Lama</label>
                <input type="password" name="current_password"
                       class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="font-medium text-slate-700">Password Baru</label>
                <input type="password" name="password"
                       class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="font-medium text-slate-700">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation"
                       class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
            </div>

            <button class="w-full py-2.5 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                Simpan Password Baru
            </button>
        </form>
    </div>
</div>
@endsection
