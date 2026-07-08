<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Kasir Manja</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex items-stretch">
    <!-- Split Left Panel (Branding & Copywriting) -->
    <div class="hidden lg:flex w-1/2 bg-slate-900 text-white relative overflow-hidden flex-col justify-between p-16">
        <!-- Background decorative elements -->
        <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-indigo-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-15%] left-[-15%] w-[400px] h-[400px] bg-rose-500/20 rounded-full blur-3xl"></div>
        
        <!-- Header Brand -->
        <div class="flex items-center gap-3 relative z-10">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white text-lg font-bold">
                🏪
            </div>
            <div>
                <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-white to-indigo-250 bg-clip-text text-transparent">Kasir Manja</span>
                <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">Sistem POS Terintegrasi</span>
            </div>
        </div>

        <!-- Hero Promo Text -->
        <div class="space-y-6 relative z-10 my-auto">
            <h1 class="text-4xl font-extrabold leading-tight tracking-tight">
                Kelola Transaksi Toko <br>
                Dengan Cara Yang <span class="text-indigo-400">Sangat Manja.</span>
            </h1>
            <p class="text-slate-400 text-base max-w-md font-medium">
                Masuk ke panel kasir Anda untuk melayani pelanggan, memantau persediaan barang, dan menganalisa omset harian secara real-time.
            </p>
            
            <div class="space-y-4 pt-4">
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 text-xs">✔</div>
                    <span class="text-sm font-semibold text-slate-300">Transaksi Kilat Kurang Dari 3 Detik</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 text-xs">✔</div>
                    <span class="text-sm font-semibold text-slate-300">Rekapitulasi Laba Kotor Otomatis</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 text-xs">✔</div>
                    <span class="text-sm font-semibold text-slate-300">Mode offline-sync aman jika internet mati</span>
                </div>
            </div>
        </div>

        <!-- Footer Copyright -->
        <div class="text-slate-500 text-xs relative z-10">
            &copy; 2026 Kasir Manja. All rights reserved.
        </div>
    </div>

    <!-- Split Right Panel (Login Form) -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 md:p-16 bg-white">
        <div class="w-full max-w-md space-y-8">
            <!-- Mobile Header Logo (Visible on smaller screens only) -->
            <div class="flex items-center gap-3 lg:hidden">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white text-lg font-bold">
                    🏪
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-indigo-600 to-rose-500 bg-clip-text text-transparent">Kasir Manja</span>
                </div>
            </div>

            <!-- Page Title -->
            <div class="space-y-2">
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Selamat Datang</h2>
                <p class="text-sm text-slate-500 font-semibold">Silakan masukkan akun kasir Anda untuk memulai sesi kerja.</p>
            </div>

            <!-- Form -->
            <form action="{{ route('dashboard') }}" method="GET" class="space-y-6">
                <!-- Username / Email Input -->
                <div class="space-y-2">
                    <label for="identity" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Username atau Email</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">👤</span>
                        <input type="text" id="identity" name="identity" required placeholder="admin@kasirmanja.com" value="admin@kasirmanja.com"
                            class="w-full bg-slate-50 border border-slate-200 focus:border-indigo-600 focus:bg-white rounded-xl py-3.5 pl-11 pr-4 text-sm font-semibold outline-none transition-all placeholder:text-slate-400">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Kata Sandi</label>
                        <a href="#" class="text-xs font-bold text-indigo-650 hover:underline">Lupa Sandi?</a>
                    </div>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">🔒</span>
                        <input type="password" id="password" name="password" required placeholder="••••••••" value="password"
                            class="w-full bg-slate-50 border border-slate-200 focus:border-indigo-600 focus:bg-white rounded-xl py-3.5 pl-11 pr-12 text-sm font-semibold outline-none transition-all placeholder:text-slate-400">
                        <!-- Password Toggle Button -->
                        <button type="button" id="toggle-pw" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-650 font-bold text-sm">
                            👁
                        </button>
                    </div>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
                        <span class="text-xs font-bold text-slate-500">Ingat Saya di Perangkat Ini</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-4 rounded-xl shadow-lg shadow-indigo-150 transition-all hover:-translate-y-0.5 text-sm text-center">
                    Mulai Masuk & Melayani
                </button>
            </form>

            <!-- Bottom Back Navigation Link -->
            <div class="text-center">
                <a href="{{ route('landing') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-660 inline-flex items-center gap-1.5 transition-colors">
                    ← Kembali ke Landing Page
                </a>
            </div>
        </div>
    </div>

    <!-- Password visibility script -->
    <script>
        const toggleBtn = document.getElementById('toggle-pw');
        const passwordInput = document.getElementById('password');

        toggleBtn.addEventListener('click', () => {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = '👁';
            }
        });
    </script>
</body>
</html>
