@extends('Dashboard.template')

@section('title', 'Tentang Web')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Title Area -->
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Tentang Web Aplikasi</h1>
        <p class="text-sm text-slate-500 font-medium font-sans">Detail profil, spesifikasi teknis, dan informasi sistem Kasir Manja.</p>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-3xl border border-slate-150 shadow-sm p-8 space-y-8">
        <!-- Overview with Logo -->
        <div class="flex flex-col sm:flex-row gap-6 items-start">
            <div class="w-16 h-16 bg-indigo-50 text-indigo-650 rounded-2xl flex items-center justify-center font-bold text-3xl shadow-sm">
                🏪
            </div>
            <div class="space-y-2 flex-1">
                <h2 class="text-xl font-extrabold text-slate-900">Kasir Manja <span class="text-xs bg-indigo-55/10 text-indigo-600 border border-indigo-100 px-2 py-0.5 rounded-full font-bold uppercase ml-2">v1.0-Beta</span></h2>
                <p class="text-sm text-slate-600 leading-relaxed font-medium">
                    Kasir Manja adalah sistem aplikasi kasir pintar (Point of Sale) modern yang dirancang untuk mempermudah pencatatan transaksi, pengelolaan stok produk, dan pelaporan keuntungan harian bagi para pelaku UMKM, ritel, dan bisnis F&B di Indonesia. Mengusung nama "Manja", kami berkomitmen memanjakan para pemilik usaha dengan antarmuka yang sangat elegan, mudah digunakan, dan sistem analisis yang serba otomatis.
                </p>
            </div>
        </div>

        <!-- Technical Specification Section -->
        <div class="border-t border-slate-150 pt-8 space-y-4">
            <h3 class="font-extrabold text-slate-850 text-base">Spesifikasi Teknologi Sistem</h3>
            <div class="grid sm:grid-cols-2 gap-4">
                <!-- Tech item 1 -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-base shadow-sm">
                        🚀
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400 font-bold uppercase tracking-wider">Framework Utama</span>
                        <span class="text-sm font-extrabold text-slate-800">Laravel 11.x (PHP)</span>
                    </div>
                </div>

                <!-- Tech item 2 -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 bg-rose-50 text-rose-550 rounded-xl flex items-center justify-center font-bold text-base shadow-sm">
                        🎨
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400 font-bold uppercase tracking-wider">Antarmuka / Styling</span>
                        <span class="text-sm font-extrabold text-slate-800">Tailwind CSS v4.x & Vite</span>
                    </div>
                </div>

                <!-- Tech item 3 -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 bg-amber-50 text-amber-550 rounded-xl flex items-center justify-center font-bold text-base shadow-sm">
                        🗄
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400 font-bold uppercase tracking-wider">Sistem Database</span>
                        <span class="text-sm font-extrabold text-slate-800">MySQL / MariaDB</span>
                    </div>
                </div>

                <!-- Tech item 4 -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex items-center gap-3">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-base shadow-sm">
                        📱
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400 font-bold uppercase tracking-wider">Desain Responsif</span>
                        <span class="text-sm font-extrabold text-slate-800">Mendukung Mobile & Tablet</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vision and Values Section -->
        <div class="border-t border-slate-150 pt-8 space-y-4">
            <h3 class="font-extrabold text-slate-850 text-base">Misi Kami</h3>
            <p class="text-sm text-slate-600 leading-relaxed font-medium">
                Mendigitalisasikan dan memberdayakan jutaan pelaku usaha kecil hingga menengah agar memiliki pencatatan keuangan yang transparan, mudah digunakan tanpa perlu keahlian akuntansi mendalam, serta meningkatkan produktivitas melalui solusi kasir modern.
            </p>
        </div>
    </div>
</div>
@endsection
