<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<div class="flex items-center justify-center min-h-screen px-6">
    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-lg border border-slate-200">

        <!-- Title -->
        <h1 class="text-2xl font-bold text-slate-800 text-center mb-1">Admin Login</h1>
        <p class="text-slate-500 text-center mb-8 text-sm">Masuk ke dashboard admin</p>

        <!-- Form -->
        <form action="#" method="POST" class="space-y-5">

            <!-- Email -->
            <div>
                <label class="text-sm font-medium text-slate-700">Email</label>
                <input type="email" 
                       class="w-full p-3 mt-1 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                       placeholder="admin@example.com">
            </div>

            <!-- Password -->
            <div>
                <label class="text-sm font-medium text-slate-700">Password</label>
                <input type="password" 
                       class="w-full p-3 mt-1 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                       placeholder="••••••••">
            </div>

            <!-- Button -->
            <button class="w-full bg-blue-600 text-white py-3 rounded-xl font-medium hover:bg-blue-700 transition">
                Login
            </button>

        </form>

        <!-- Go to register -->
        <p class="text-center text-sm text-slate-600 mt-6">
            Belum punya akun admin? 
            <a href="{{ route('register_admin') }}" class="text-blue-600 font-medium hover:underline">
                Daftar
            </a>
        </p>

    </div>
</div>

</body>
</html>
