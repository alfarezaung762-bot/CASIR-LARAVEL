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

    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-60 bg-indigo-950 text-slate-300 flex flex-col shrink-0">
        <!-- Brand Logo -->
        <div class="h-16 flex items-center gap-3 px-5 border-b border-white/[0.06]">
            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shadow-sm">
                <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
            <div>
                <span class="text-sm font-bold text-white tracking-tight block leading-tight">Kasir Manja</span>
                <span class="text-[10px] text-indigo-300/70 font-medium uppercase tracking-wider">POS & Management</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-3 py-5 space-y-0.5 overflow-y-auto">
            <div class="text-[10px] text-indigo-400/50 font-semibold uppercase tracking-wider px-3 mb-3">Navigasi Utama</div>
            
            <!-- 1. Kasir / POS -->
            <a href="{{ route('user.pos.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium transition-all {{ request()->routeIs('user.pos.*') ? 'bg-indigo-600 text-white' : 'hover:bg-white/[0.06] hover:text-white' }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5"/>
                </svg>
                <span>Kasir POS</span>
            </a>

            <!-- 2. Riwayat Transaksi -->
            <a href="{{ route('user.history.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium transition-all {{ request()->routeIs('user.history.*') ? 'bg-indigo-600 text-white' : 'hover:bg-white/[0.06] hover:text-white' }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Transaksi</span>
            </a>

            <!-- Admin Only -->
            @if ($isAdmin)
                <div class="text-[10px] text-indigo-400/50 font-semibold uppercase tracking-wider px-3 mt-5 mb-3">Kelola Toko</div>

                <!-- 3. Menu & Kategori -->
                <a href="{{ route('user.menu.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium transition-all {{ request()->routeIs('user.menu.*') ? 'bg-indigo-600 text-white' : 'hover:bg-white/[0.06] hover:text-white' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                    </svg>
                    <span>Menu & Kategori</span>
                </a>

                <!-- 4. Kelola Pegawai -->
                <a href="{{ route('user.pegawai.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium transition-all {{ request()->routeIs('user.pegawai.*') ? 'bg-indigo-600 text-white' : 'hover:bg-white/[0.06] hover:text-white' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                    <span>Kelola Pegawai</span>
                </a>

                <!-- 5. Pengaturan -->
                <a href="{{ route('user.settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium transition-all {{ request()->routeIs('user.settings.*') ? 'bg-indigo-600 text-white' : 'hover:bg-white/[0.06] hover:text-white' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Pengaturan Toko</span>
                </a>
            @endif
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-3 border-t border-white/[0.06]">
            <form action="{{ route('user.logout') }}" method="POST" id="user-logout-form" class="hidden">
                @csrf
            </form>
            <a href="#" onclick="event.preventDefault(); document.getElementById('user-logout-form').submit();" class="flex items-center justify-center gap-2 w-full text-rose-300/80 hover:text-rose-200 hover:bg-rose-500/10 transition-colors text-xs font-medium py-2.5 rounded-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                </svg>
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0 min-h-screen">
        <!-- Topbar -->
        <header class="h-14 bg-white border-b border-slate-200/80 flex items-center justify-between px-6 shrink-0">
            <div class="flex items-center gap-3">
                <span class="text-[11px] font-semibold text-indigo-600 uppercase tracking-wide bg-indigo-50 px-2.5 py-1 rounded-md">
                    {{ $userRole }}
                </span>
                <span class="text-[13px] font-medium text-slate-500 hidden sm:inline" id="user-current-time">Memuat Jam...</span>
            </div>

            <!-- Profile -->
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <span class="block text-[13px] font-semibold text-slate-800">{{ $currentUser->name }}</span>
                    <span class="block text-[11px] text-slate-400 font-normal">
                        {{ $isAdmin ? ($currentUser->email ?? 'Admin Google') : 'ID: ' . $currentUser->login_id }}
                    </span>
                </div>
                @if($isAdmin && $currentUser->avatar_url)
                    <img src="{{ $currentUser->avatar_url }}" class="w-8 h-8 rounded-lg border border-slate-200 object-cover" alt="Avatar">
                @else
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white font-semibold flex items-center justify-center text-xs">
                        {{ strtoupper(substr($currentUser->name, 0, 2)) }}
                    </div>
                @endif
            </div>
        </header>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="mx-6 mt-4 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-medium text-[13px]">
                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-600 ml-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-6 mt-4 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-medium text-[13px]">
                    <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-600 ml-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        <!-- Main Content -->
        <div class="flex-1 p-6 overflow-y-auto">
            @yield('content')
        </div>
    </main>

    <!-- Idle Auto-Logout Warning Modal -->
    <div id="idle-warning-modal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.7); backdrop-filter:blur(6px); align-items:center; justify-content:center;">
        <div style="background:white; border-radius:1rem; padding:2rem; max-width:380px; width:90%; text-align:center; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
            <div style="width:48px; height:48px; background:#EEF2FF; border-radius:0.75rem; display:flex; align-items:center; justify-content:center; margin:0 auto 1rem;">
                <svg style="width:24px; height:24px; color:#4F46E5;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 style="font-size:1.1rem; font-weight:700; color:#1E293B; margin-bottom:0.4rem;">Sesi Tidak Aktif</h3>
            <p style="font-size:0.8rem; color:#64748B; margin-bottom:1.25rem; line-height:1.5;">Anda akan otomatis logout dalam <strong id="idle-countdown" style="color:#4F46E5; font-size:1rem;">60</strong> detik karena tidak ada aktivitas.</p>
            <button onclick="resetIdleTimer()" style="background:#4F46E5; color:white; border:none; padding:0.6rem 1.75rem; border-radius:0.6rem; font-weight:600; font-size:0.8rem; cursor:pointer; transition:background 0.15s;" onmouseover="this.style.background='#4338CA'" onmouseout="this.style.background='#4F46E5'">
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
