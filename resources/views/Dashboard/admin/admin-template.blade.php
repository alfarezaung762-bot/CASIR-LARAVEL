<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Kasir Manja</title>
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
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col md:flex-row">
    <!-- Admin Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-300 flex flex-col shrink-0 border-r border-slate-850">
        <!-- Sidebar Brand Logo -->
        <div class="h-20 flex items-center gap-3 px-6 border-b border-slate-800">
            <div class="w-9 h-9 bg-rose-600 rounded-xl flex items-center justify-center shadow-lg shadow-rose-500/20 text-white font-extrabold text-lg">
                🛡
            </div>
            <div>
                <span class="text-lg font-black text-white tracking-tight bg-gradient-to-r from-white to-rose-300 bg-clip-text text-transparent">Kasir Manja</span>
                <span class="block text-[10px] text-rose-400 font-bold uppercase tracking-wider">Admin Panel</span>
            </div>
        </div>

        <!-- Admin Sidebar Navigation Menu -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider px-3 mb-2">Menu Admin</div>
            
            <!-- Dashboard Link -->
            @if (Auth::guard('admin')->user()->is_mutlak || in_array('dashboard', Auth::guard('admin')->user()->accessible_pages ?? []))
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-rose-600 text-white shadow-lg shadow-rose-600/10' : 'hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path>
                </svg>
                <span>Dashboard</span>
            </a>
            @endif

            <!-- Pengaturan Administrator Link -->
            @if (Auth::guard('admin')->user()->is_mutlak || in_array('settings', Auth::guard('admin')->user()->accessible_pages ?? []))
            <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('admin.settings') ? 'bg-rose-600 text-white shadow-lg shadow-rose-600/10' : 'hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>Pengaturan Admin</span>
            </a>
            @endif
        </nav>

        <!-- Sidebar Footer Actions -->
        <div class="p-4 border-t border-slate-800 bg-slate-950 space-y-2">
            <form action="{{ route('admin.logout') }}" method="POST" id="admin-logout-form" class="hidden">
                @csrf
            </form>
            <a href="#" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();" class="flex items-center justify-center gap-2 w-full bg-rose-600/10 hover:bg-rose-600/20 border border-rose-600/20 transition-colors text-xs font-bold text-rose-400 py-3 rounded-xl">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span>Logout Admin</span>
            </a>
            <a href="{{ route('landing') }}" class="flex items-center justify-center gap-2 w-full bg-slate-800 hover:bg-slate-700 hover:text-white transition-colors text-xs font-bold text-slate-350 py-3 rounded-xl shadow-md border border-slate-750">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali Ke Landing</span>
            </a>
        </div>
    </aside>

    <!-- Main Content Container -->
    <main class="flex-1 flex flex-col min-w-0 min-h-screen">
        <!-- Top Navigation Bar -->
        <header class="h-20 bg-white border-b border-slate-150 flex items-center justify-between px-6 md:px-8 shrink-0">
            <!-- Left Header Section (Page Info / Time) -->
            <div class="flex items-center gap-4">
                <div class="hidden sm:block">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Admin Panel Aktif</span>
                    <span class="text-sm font-extrabold text-slate-700" id="admin-current-time">Memuat Jam...</span>
                </div>
            </div>

            <!-- Right Header Section (Admin Profil & Status) -->
            <div class="flex items-center gap-4">
                <!-- Status Badge -->
                <div class="flex items-center gap-2 bg-rose-50 text-rose-600 border border-rose-100 rounded-full px-3.5 py-1 text-xs font-extrabold">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                    <span>Mode Admin</span>
                </div>

                <!-- Admin Profile -->
                <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                    <div class="text-right hidden sm:block">
                        <span class="block text-sm font-extrabold text-slate-850">{{ Auth::guard('admin')->user()->name }}</span>
                        <span class="block text-[10px] text-rose-600 font-bold uppercase">
                            {{ Auth::guard('admin')->user()->is_mutlak ? 'Admin Mutlak' : 'Admin Kustom' }}
                        </span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-650 font-extrabold text-xs shadow-sm">
                        {{ strtoupper(substr(Auth::guard('admin')->user()->name, 0, 2)) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Main Content Grid -->
        <div class="flex-1 p-6 md:p-8 overflow-y-auto">
            @yield('content')
        </div>
    </main>

    <!-- Idle Auto-Logout Warning Modal -->
    <div id="idle-warning-modal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.85); backdrop-filter:blur(8px); align-items:center; justify-content:center;">
        <div style="background:white; border-radius:1.25rem; padding:2.5rem; max-width:420px; width:90%; text-align:center; box-shadow:0 25px 50px rgba(0,0,0,0.3);">
            <div style="width:64px; height:64px; background:#FEF2F2; border-radius:1rem; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-size:2rem;">⏰</div>
            <h3 style="font-size:1.25rem; font-weight:800; color:#1E293B; margin-bottom:0.5rem;">Sesi Tidak Aktif</h3>
            <p style="font-size:0.875rem; color:#64748B; margin-bottom:1.25rem;">Anda akan otomatis logout dalam <strong id="idle-countdown" style="color:#E11D48; font-size:1.125rem;">60</strong> detik karena tidak ada aktivitas.</p>
            <button onclick="resetIdleTimer()" style="background:linear-gradient(135deg,#E11D48,#BE123C); color:white; border:none; padding:0.75rem 2rem; border-radius:0.75rem; font-weight:700; font-size:0.875rem; cursor:pointer; box-shadow:0 4px 12px rgba(225,29,72,0.3); transition:transform 0.15s;">
                Tetap Login
            </button>
        </div>
    </div>

    <!-- Live Time Script -->
    <script>
        function updateAdminTime() {
            const timeSpan = document.getElementById('admin-current-time');
            if (timeSpan) {
                const now = new Date();
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
                timeSpan.textContent = now.toLocaleDateString('id-ID', options);
            }
        }
        updateAdminTime();
        setInterval(updateAdminTime, 1000);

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
                    // Auto-logout: submit the admin logout form
                    document.getElementById('admin-logout-form').submit();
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
                // Only reset if warning is NOT showing (don't hide warning on accidental mouse move)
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
