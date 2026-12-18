<!DOCTYPE html>
<html lang="id">
<head>

<!-- FONT  -->
<!-- Font Pixelify Sans -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body, button, input, select, textarea {
        font-family: 'Pixelify Sans', sans-serif !important;
    }
    
    .material-icons {
        font-family: 'Material Icons' !important;
    }
</style>
<!-- FONT  -->


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Toko Jersey</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl overflow-hidden">
        <div class="bg-slate-800 p-6 text-center text-white">
            <div class="bg-emerald-500 w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-3 shadow-md">
                <span class="material-icons text-2xl">checkroom</span>
            </div>
            <h2 class="text-xl font-bold tracking-wide">TOKO JERSEY</h2>
            <p class="text-xs text-slate-400 mt-1">Silakan login untuk mengelola katalog</p>
        </div>

        <form action="{{ route('login.proses') }}" method="POST" class="p-6 space-y-4">
            @csrf
            @error('login_error')
                <div class="bg-red-50 border border-red-200 text-red-600 px-3 py-2 rounded-lg text-xs font-medium text-center">
                    {{ $message }}
                </div>
            @enderror

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email Admin</label>
                <input type="email" name="email" placeholder="admin@jersey.com" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl shadow-sm transition">
                Masuk ke Dashboard
            </button>
        </form>
    </div>

</body>
</html>