<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS Kasir Manja') - User Admin Panel</title>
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
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col md:flex-row">
    @php
        $isAdmin = Auth::guard('web')->check();
        $isEmployee = Auth::guard('employee')->check();
        $currentUser = $isAdmin ? Auth::guard('web')->user() : Auth::guard('employee')->user();
        $userRole = $isAdmin ? 'Admin Toko' : ucfirst(Auth::guard('employee')->user()->role);
    @endphp

    <!-- User Admin Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-indigo-950 text-slate-300 flex flex-col shrink-0 border-r border-indigo-900">
        <!-- Sidebar Brand Logo -->
        <div class="h-20 flex items-center gap-3 px-6 border-b border-indigo-900/60 bg-indigo-950/80">
            <div class="w-10 h-10 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-600/30 text-white font-extrabold text-xl">
                🏪
            </div>
            <div>
                <span class="text-lg font-black text-white tracking-tight bg-gradient-to-r from-white via-indigo-100 to-indigo-300 bg-clip-text text-transparent">Kasir Manja</span>
                <span class="block text-[10px] text-indigo-300 font-bold uppercase tracking-wider">POS & Management</span>
            </div>
        </div>

        <!-- Sidebar Navigation Menu (Role-Based Dynamic) -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <div class="text-[10px] text-indigo-400/70 font-bold uppercase tracking-wider px-3 mb-2">Navigasi Utama</div>
            
            <!-- 1. Kasir / POS (Semua Role) -->
            <a href="{{ route('user.pos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('user.pos.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-indigo-900/50 hover:text-white' }}">
                <span class="text-lg">🛒</span>
                <span>Kasir POS</span>
            </a>

            <!-- 2. Riwayat Transaksi (Semua Role) -->
            <a href="{{ route('user.history.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('user.history.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-indigo-900/50 hover:text-white' }}">
                <span class="text-lg">📜</span>
                <span>Riwayat Transaksi</span>
            </a>

            <!-- Khusus Admin Toko -->
            @if ($isAdmin)
                <div class="text-[10px] text-indigo-400/70 font-bold uppercase tracking-wider px-3 mt-6 mb-2">Kelola Toko (Admin)</div>

                <!-- 3. Kelola Menu & Kategori -->
                <a href="{{ route('user.menu.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('user.menu.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-indigo-900/50 hover:text-white' }}">
                    <span class="text-lg">🍔</span>
                    <span>Menu & Kategori</span>
                </a>

                <!-- 4. Kelola Pegawai -->
                <a href="{{ route('user.pegawai.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('user.pegawai.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-indigo-900/50 hover:text-white' }}">
                    <span class="text-lg">👥</span>
                    <span>Kelola Pegawai</span>
                </a>

                <!-- 5. Pengaturan System -->
                <a href="{{ route('user.settings.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('user.settings.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'hover:bg-indigo-900/50 hover:text-white' }}">
                    <span class="text-lg">⚙️</span>
                    <span>Pengaturan Toko</span>
                </a>
            @endif
        </nav>

        <!-- Sidebar Footer Logout Action -->
        <div class="p-4 border-t border-indigo-900/80 bg-indigo-950 space-y-2">
            <form action="{{ route('user.logout') }}" method="POST" id="user-logout-form" class="hidden">
                @csrf
            </form>
            <a href="#" onclick="event.preventDefault(); document.getElementById('user-logout-form').submit();" class="flex items-center justify-center gap-2 w-full bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 transition-colors text-xs font-bold text-rose-300 py-3 rounded-xl">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span>Keluar (Logout)</span>
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0 min-h-screen">
        <!-- Topbar Navigation -->
        <header class="h-20 bg-white border-b border-slate-200/80 flex items-center justify-between px-6 md:px-8 shrink-0 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest bg-indigo-50 border border-indigo-100 px-3 py-1 rounded-full">
                    {{ $userRole }}
                </span>
                <span class="text-sm font-extrabold text-slate-700 hidden sm:inline" id="user-current-time">Memuat Jam...</span>
            </div>

            <!-- Profile Info -->
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <span class="block text-sm font-extrabold text-slate-900">{{ $currentUser->name }}</span>
                    <span class="block text-[11px] text-slate-400 font-bold">
                        {{ $isAdmin ? ($currentUser->email ?? 'Admin Google') : 'ID: ' . $currentUser->login_id }}
                    </span>
                </div>
                @if($isAdmin && $currentUser->avatar_url)
                    <img src="{{ $currentUser->avatar_url }}" class="w-10 h-10 rounded-xl border border-indigo-200 object-cover shadow-sm" alt="Avatar">
                @else
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white font-black flex items-center justify-center text-sm shadow-md shadow-indigo-600/20">
                        {{ strtoupper(substr($currentUser->name, 0, 2)) }}
                    </div>
                @endif
            </div>
        </header>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="mx-6 mt-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3 font-semibold text-sm">
                    <span class="text-emerald-500 font-bold text-lg">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 font-bold text-xs">✕</button>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-6 mt-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3 font-semibold text-sm">
                    <span class="text-rose-500 font-bold text-lg">⚠️</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-500 font-bold text-xs">✕</button>
            </div>
        @endif

        <!-- Main View Content -->
        <div class="flex-1 p-6 md:p-8 overflow-y-auto">
            @yield('content')
        </div>
    </main>

    <!-- Idle Auto-Logout Warning Modal -->
    <div id="idle-warning-modal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.85); backdrop-filter:blur(8px); align-items:center; justify-content:center;">
        <div style="background:white; border-radius:1.25rem; padding:2.5rem; max-width:420px; width:90%; text-align:center; box-shadow:0 25px 50px rgba(0,0,0,0.3);">
            <div style="width:64px; height:64px; background:#EEF2FF; border-radius:1rem; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-size:2rem;">⏰</div>
            <h3 style="font-size:1.25rem; font-weight:800; color:#1E293B; margin-bottom:0.5rem;">Sesi Tidak Aktif</h3>
            <p style="font-size:0.875rem; color:#64748B; margin-bottom:1.25rem;">Anda akan otomatis logout dalam <strong id="idle-countdown" style="color:#4F46E5; font-size:1.125rem;">60</strong> detik karena tidak ada aktivitas.</p>
            <button onclick="resetIdleTimer()" style="background:linear-gradient(135deg,#4F46E5,#4338CA); color:white; border:none; padding:0.75rem 2rem; border-radius:0.75rem; font-weight:700; font-size:0.875rem; cursor:pointer; box-shadow:0 4px 12px rgba(79,70,229,0.3); transition:transform 0.15s;">
                Tetap Login
            </button>
        </div>
    </div>

    <script>
        function updateUserTime() {
            const timeSpan = document.getElementById('user-current-time');
            if (timeSpan) {
                const now = new Date();
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
                timeSpan.textContent = now.toLocaleDateString('id-ID', options);
            }
        }
        updateUserTime();
        setInterval(updateUserTime, 1000);

        // === IDLE AUTO-LOGOUT SYSTEM ===
        // Waktu idle sebelum peringatan muncul (15 menit = 900000 ms)
        const IDLE_TIMEOUT = 15 * 60 * 1000;
        // Waktu countdown sebelum auto-logout (60 detik)
        const COUNTDOWN_SECONDS = 60;

        let idleTimer = null;
        let countdownTimer = null;
        let countdownValue = COUNTDOWN_SECONDS;

        function showIdleWarning() {
            const modal = document.getElementById('idle-warning-modal');
            modal.style.display = 'flex';
            countdownValue = COUNTDOWN_SECONDS;
            document.getElementById('idle-countdown').textContent = countdownValue;

            countdownTimer = setInterval(function() {
                countdownValue--;
                document.getElementById('idle-countdown').textContent = countdownValue;
                if (countdownValue <= 0) {
                    clearInterval(countdownTimer);
                    // Auto-logout: submit the user logout form
                    document.getElementById('user-logout-form').submit();
                }
            }, 1000);
        }

        function resetIdleTimer() {
            // Hide warning modal
            const modal = document.getElementById('idle-warning-modal');
            modal.style.display = 'none';

            // Clear existing timers
            if (idleTimer) clearTimeout(idleTimer);
            if (countdownTimer) clearInterval(countdownTimer);

            // Start new idle timer
            idleTimer = setTimeout(showIdleWarning, IDLE_TIMEOUT);
        }

        // Track user activity events
        ['mousemove', 'keydown', 'mousedown', 'touchstart', 'scroll', 'click'].forEach(function(event) {
            document.addEventListener(event, function() {
                // Only reset if warning is NOT showing
                const modal = document.getElementById('idle-warning-modal');
                if (modal.style.display === 'none' || modal.style.display === '') {
                    resetIdleTimer();
                }
            }, { passive: true });
        });

        // Initialize idle timer on page load
        resetIdleTimer();
    </script>
</body>
</html>
