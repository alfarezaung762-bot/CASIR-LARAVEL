@extends('Dashboard.template')

@section('title', 'Dashboard Utama')

@section('content')
<div class="space-y-8">
    <!-- Header Page Title & Subtitle -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Ringkasan Penjualan</h1>
            <p class="text-sm text-slate-500 font-medium">Selamat datang kembali! Berikut kinerja bisnis Anda hari ini.</p>
        </div>
        <div class="flex gap-3">
            <button class="bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 px-4 py-2.5 rounded-xl text-xs font-bold shadow-sm transition-all">
                📅 Pilih Tanggal
            </button>
            <button class="bg-indigo-600 text-white hover:bg-indigo-700 px-4 py-2.5 rounded-xl text-xs font-bold shadow-lg shadow-indigo-150 transition-all">
                ⚡ Unduh Laporan
            </button>
        </div>
    </div>

    <!-- Key Metrics Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Metric Card 1: Revenue -->
        <div class="bg-white p-6 rounded-2xl border border-slate-150 shadow-sm hover:shadow-md transition-all group">
            <div class="flex justify-between items-start">
                <div class="space-y-2">
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Total Pendapatan</span>
                    <span class="text-2xl font-extrabold text-slate-900 block group-hover:text-indigo-600 transition-colors">Rp 8.450.000</span>
                </div>
                <div class="w-10 h-10 bg-indigo-50 text-indigo-650 rounded-xl flex items-center justify-center font-bold text-lg">
                    💰
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs">
                <span class="text-emerald-500 font-extrabold">▲ +12.4%</span>
                <span class="text-slate-400 font-semibold">dari kemarin</span>
            </div>
        </div>

        <!-- Metric Card 2: Transactions -->
        <div class="bg-white p-6 rounded-2xl border border-slate-150 shadow-sm hover:shadow-md transition-all group">
            <div class="flex justify-between items-start">
                <div class="space-y-2">
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Jumlah Transaksi</span>
                    <span class="text-2xl font-extrabold text-slate-900 block group-hover:text-rose-500 transition-colors">142 Pesanan</span>
                </div>
                <div class="w-10 h-10 bg-rose-50 text-rose-500 rounded-xl flex items-center justify-center font-bold text-lg">
                    🛒
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs">
                <span class="text-emerald-500 font-extrabold">▲ +8.2%</span>
                <span class="text-slate-400 font-semibold">dari kemarin</span>
            </div>
        </div>

        <!-- Metric Card 3: Items Sold -->
        <div class="bg-white p-6 rounded-2xl border border-slate-150 shadow-sm hover:shadow-md transition-all group">
            <div class="flex justify-between items-start">
                <div class="space-y-2">
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Produk Terjual</span>
                    <span class="text-2xl font-extrabold text-slate-900 block group-hover:text-amber-500 transition-colors">389 Item</span>
                </div>
                <div class="w-10 h-10 bg-amber-50 text-amber-500 rounded-xl flex items-center justify-center font-bold text-lg">
                    📦
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs">
                <span class="text-rose-500 font-extrabold">▼ -2.1%</span>
                <span class="text-slate-400 font-semibold">dari kemarin</span>
            </div>
        </div>

        <!-- Metric Card 4: Active Shift -->
        <div class="bg-white p-6 rounded-2xl border border-slate-150 shadow-sm hover:shadow-md transition-all group">
            <div class="flex justify-between items-start">
                <div class="space-y-2">
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Kasir Bertugas</span>
                    <span class="text-2xl font-extrabold text-slate-900 block group-hover:text-emerald-550 transition-colors">3 Aktif</span>
                </div>
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-lg">
                    👤
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs">
                <span class="text-emerald-500 font-extrabold">Online</span>
                <span class="text-slate-400 font-semibold">Shift Siang</span>
            </div>
        </div>
    </div>

    <!-- Charts & Tables Grid -->
    <div class="grid lg:grid-cols-12 gap-8">
        <!-- Sales Performance SVG Chart (Left Column) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-150 shadow-sm space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="font-extrabold text-slate-850 text-base">Grafik Penjualan Mingguan</h3>
                    <span class="text-xs text-slate-400 font-semibold">Periode 1 Juli - 7 Juli 2026</span>
                </div>
                <span class="text-xs bg-indigo-50 text-indigo-650 px-2.5 py-1 rounded-lg font-bold">Total: Rp 48.200.000</span>
            </div>

            <!-- Beautiful Mock Line Chart SVG -->
            <div class="relative w-full h-64 bg-slate-50 rounded-2xl border border-slate-100 flex items-end p-4">
                <svg class="absolute inset-0 w-full h-full p-4" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <!-- Grid Lines -->
                    <line x1="0" y1="20" x2="100" y2="20" stroke="#f1f5f9" stroke-width="0.5"/>
                    <line x1="0" y1="40" x2="100" y2="40" stroke="#f1f5f9" stroke-width="0.5"/>
                    <line x1="0" y1="60" x2="100" y2="60" stroke="#f1f5f9" stroke-width="0.5"/>
                    <line x1="0" y1="80" x2="100" y2="80" stroke="#f1f5f9" stroke-width="0.5"/>
                    
                    <!-- Line Area Gradient -->
                    <defs>
                        <linearGradient id="chart-grad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#4f46e5" stop-opacity="0.25"/>
                            <stop offset="100%" stop-color="#4f46e5" stop-opacity="0.0"/>
                        </linearGradient>
                    </defs>
                    <path d="M 0 90 Q 15 50, 30 65 T 60 30 T 90 20 L 100 20 L 100 90 Z" fill="url(#chart-grad)" />
                    
                    <!-- Line Stroke -->
                    <path d="M 0 90 Q 15 50, 30 65 T 60 30 T 90 20 L 100 20" fill="none" stroke="#4f46e5" stroke-width="2.5" stroke-linecap="round" />
                </svg>
                
                <!-- X-Axis Labels -->
                <div class="w-full flex justify-between text-[9px] text-slate-400 font-extrabold px-1">
                    <span>Senin</span>
                    <span>Selasa</span>
                    <span>Rabu</span>
                    <span>Kamis</span>
                    <span>Jumat</span>
                    <span>Sabtu</span>
                    <span>Minggu</span>
                </div>
            </div>
        </div>

        <!-- Recent Transactions Panel (Right Column) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-150 shadow-sm space-y-6">
            <h3 class="font-extrabold text-slate-850 text-base">Pesanan Terkini</h3>
            
            <div class="space-y-4">
                <!-- Order Item 1 -->
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-slate-100/50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center font-bold text-sm">
                            🍔
                        </div>
                        <div>
                            <span class="block font-bold text-slate-800 text-xs">TRX-9821-Manja</span>
                            <span class="block text-[9px] text-slate-400 font-semibold">12 Mins ago &bull; Kopi + Roti</span>
                        </div>
                    </div>
                    <span class="text-xs font-black text-slate-850">Rp 45.000</span>
                </div>

                <!-- Order Item 2 -->
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-slate-100/50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-indigo-50 text-indigo-650 rounded-xl flex items-center justify-center font-bold text-sm">
                            ☕
                        </div>
                        <div>
                            <span class="block font-bold text-slate-800 text-xs">TRX-9820-Manja</span>
                            <span class="block text-[9px] text-slate-400 font-semibold">24 Mins ago &bull; Kopi Manja</span>
                        </div>
                    </div>
                    <span class="text-xs font-black text-slate-850">Rp 18.000</span>
                </div>

                <!-- Order Item 3 -->
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-slate-100/50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-sm">
                            🥗
                        </div>
                        <div>
                            <span class="block font-bold text-slate-800 text-xs">TRX-9819-Manja</span>
                            <span class="block text-[9px] text-slate-400 font-semibold">45 Mins ago &bull; Gado Gado</span>
                        </div>
                    </div>
                    <span class="text-xs font-black text-slate-850">Rp 25.000</span>
                </div>
            </div>

            <!-- View More Button -->
            <button class="w-full text-center border-2 border-dashed border-slate-200 hover:border-slate-350 hover:bg-slate-50 text-slate-500 font-extrabold text-xs py-3.5 rounded-2xl transition-all">
                Lihat Semua Transaksi
            </button>
        </div>
    </div>
</div>
@endsection
