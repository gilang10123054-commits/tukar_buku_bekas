<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

    <!-- LAYOUT WRAPPER -->
    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-white border-r border-slate-200 p-6 shadow-sm hidden lg:block">

            <h2 class="text-xl font-bold text-slate-800 mb-6">Admin Panel</h2>

            <nav class="space-y-2">

                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-700">
                    <span>🏠</span> <span>Overview</span>
                </a>

                <a href="{{ route('daftar_user') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-700">
                    <span>👥</span> <span>Pengguna</span>
                </a>

                <a href="{{ route('admin_books') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-700">
                    <span>📚</span> <span>Daftar Buku</span>
                </a>

                <a href="{{ route('admin_swaps') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-700">
                    <span>🔁</span> <span>Transaksi Tukar</span>
                </a>

                <a href="{{ route('admin_reports') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-700">
                    <span>📊</span> <span>Laporan</span>
                </a>
                
                <a href="{{ route('login_admin') }}" 
                   class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-slate-100 text-slate-700">
                    <span>🚪</span> 
                    <span>Log Out</span>
                </a>

            </nav>

            <!-- Quick Actions -->
            <div class="mt-8 border-t pt-4">

                <p class="text-xs text-slate-500 mb-3">Quick Actions</p>

                <div class="flex flex-col gap-2">

                    <button class="w-full text-sm px-3 py-2 border rounded-lg hover:bg-slate-100">
                        Export CSV
                    </button>

                </div>

            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-8">
            @yield('content')
        </main>

    </div>

</body>
</html>
