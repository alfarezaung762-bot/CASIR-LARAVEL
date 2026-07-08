<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Kasir Manja</title>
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
    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-300 flex flex-col shrink-0 border-r border-slate-850">
        <!-- Sidebar Brand Logo -->
        <div class="h-20 flex items-center gap-3 px-6 border-b border-slate-800">
            <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20 text-white font-extrabold text-lg">
                🏪
            </div>
            <div>
                <span class="text-lg font-black text-white tracking-tight bg-gradient-to-r from-white to-rose-300 bg-clip-text text-transparent">Kasir Manja</span>
                <span class="block text-[10px] text-indigo-400 font-bold uppercase tracking-wider">Dashboard Panel</span>
            </div>
        </div>

        <!-- Sidebar Navigation Menu -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider px-3 mb-2">Menu Utama</div>
            
            <!-- Dashboard Home Link -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/10' : 'hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Tentang Web Link -->
            <a href="{{ route('tentang') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('tentang') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/10' : 'hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Tentang Web</span>
            </a>

            <!-- Login Link -->
            <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('login') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/10' : 'hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                <span>Halaman Login</span>
            </a>

            <!-- Divider -->
            <hr class="border-slate-800 my-4">
            
            <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider px-3 mb-2">Modul Kasir (Demo)</div>
            
            <!-- Disabled Mock Links for Premium UI appearance -->
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-500 cursor-not-allowed">
                <span>🛒 Transaksi Baru</span>
                <span class="ml-auto text-[9px] bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded font-bold uppercase">Pro</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-500 cursor-not-allowed">
                <span>📦 Kelola Produk</span>
                <span class="ml-auto text-[9px] bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded font-bold uppercase">Pro</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-500 cursor-not-allowed">
                <span>📈 Laporan Penjualan</span>
                <span class="ml-auto text-[9px] bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded font-bold uppercase">Pro</span>
            </a>
        </nav>

        <!-- Sidebar Footer Action -->
        <div class="p-4 border-t border-slate-800 bg-slate-950">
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
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Sistem Aktif</span>
                    <span class="text-sm font-extrabold text-slate-700" id="current-time">Memuat Jam...</span>
                </div>
            </div>

            <!-- Right Header Section (User Profil & Status) -->
            <div class="flex items-center gap-4">
                <!-- Status Badge -->
                <div class="flex items-center gap-2 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-full px-3.5 py-1 text-xs font-extrabold">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Koneksi Stabil</span>
                </div>

                <!-- User Profile -->
                <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                    <div class="text-right hidden sm:block">
                        <span class="block text-sm font-extrabold text-slate-850">Kasir Manja Admin</span>
                        <span class="block text-[10px] text-indigo-600 font-bold uppercase">Administrator</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-650 font-extrabold text-sm shadow-sm">
                        KM
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Main Content Grid -->
        <div class="flex-1 p-6 md:p-8 overflow-y-auto">
            @yield('content')
        </div>
    </main>

    <!-- Live Time Script -->
    <script>
        function updateTime() {
            const timeSpan = document.getElementById('current-time');
            if (timeSpan) {
                const now = new Date();
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
                timeSpan.textContent = now.toLocaleDateString('id-ID', options);
            }
        }
        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>
