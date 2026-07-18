<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Kasir Manja</title>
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
                <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">Panel Administrator</span>
            </div>
        </div>

        <!-- Hero Promo Text -->
        <div class="space-y-6 relative z-10 my-auto">
            <div class="inline-flex items-center gap-2 bg-rose-500/10 border border-rose-500/20 rounded-full px-4 py-1.5 text-rose-400 text-xs font-extrabold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                Area Khusus Administrator
            </div>
            <h1 class="text-4xl font-extrabold leading-tight tracking-tight">
                Login Panel <br>
                <span class="text-indigo-400">Administrator</span> Kasir Manja
            </h1>
            <p class="text-slate-400 text-base max-w-md font-medium">
                Halaman ini hanya diperuntukkan bagi administrator sistem. Masukkan kredensial admin Anda untuk mengakses panel pengelolaan.
            </p>
            
            <div class="space-y-4 pt-4">
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 text-xs">🔐</div>
                    <span class="text-sm font-semibold text-slate-300">Akses Penuh ke Pengaturan Sistem</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 text-xs">👥</div>
                    <span class="text-sm font-semibold text-slate-300">Kelola Akun Admin & Kasir</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 text-xs">📊</div>
                    <span class="text-sm font-semibold text-slate-300">Pantau Seluruh Aktivitas Toko</span>
                </div>
            </div>
        </div>

        <!-- Footer Copyright -->
        <div class="text-slate-500 text-xs relative z-10">
            &copy; 2026 Kasir Manja. Admin Panel — Akses Terbatas.
        </div>
    </div>

    <!-- Split Right Panel (Admin Login Form) -->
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

            <!-- Admin Badge -->
            <div class="inline-flex items-center gap-2 bg-rose-50 border border-rose-100 rounded-full px-3 py-1 text-rose-600 text-[10px] font-extrabold uppercase tracking-wider">
                🛡 Login Administrator
            </div>

            <!-- Page Title -->
            <div class="space-y-2">
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Masuk sebagai Admin</h2>
                <p class="text-sm text-slate-500 font-semibold">Silakan masukkan kredensial administrator untuk mengakses panel pengelolaan.</p>
            </div>

            <!-- Error and Session Alerts -->
            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-100 rounded-2xl p-4 flex gap-3 items-start text-rose-700 text-xs font-bold leading-relaxed">
                    <span class="text-sm">⚠️</span>
                    <div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl p-4 flex gap-3 items-start text-xs font-bold leading-relaxed">
                    <span class="text-sm">✅</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl p-4 flex gap-3 items-start text-xs font-bold leading-relaxed">
                    <span class="text-sm">⚠️</span>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6">
                @csrf
                <!-- Username / Email Input -->
                <div class="space-y-2">
                    <label for="identity" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Username atau Email Admin</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">🛡</span>
                        <input type="text" id="identity" name="identity" required placeholder="admin@kasirmanja.com" value="{{ old('identity', 'admin@kasirmanja.com') }}"
                            class="w-full bg-slate-50 border border-slate-200 focus:border-indigo-600 focus:bg-white rounded-xl py-3.5 pl-11 pr-4 text-sm font-semibold outline-none transition-all placeholder:text-slate-400">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">Kata Sandi Admin</label>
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
                    Masuk ke Panel Admin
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
