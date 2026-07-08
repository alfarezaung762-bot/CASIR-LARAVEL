<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Manja - Aplikasi POS & Sistem Kasir Terbaik untuk Bisnis Anda</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Instrument Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden">
    <!-- Top Bar Navigation -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-indigo-600 to-rose-500 bg-clip-text text-transparent">Kasir Manja</span>
                        <span class="block text-[10px] text-slate-400 font-semibold tracking-wider uppercase">Sistem POS Cerdas</span>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#fitur" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Fitur Utama</a>
                    <a href="#solusi" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Solusi Bisnis</a>
                    <a href="{{ route('tentang') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Tentang Kami</a>
                    <a href="#" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Harga</a>
                </nav>

                <!-- Action Buttons -->
                <div class="hidden sm:flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-sm font-bold text-slate-700 hover:text-indigo-600 px-4 py-2.5 rounded-lg transition-colors">Masuk</a>
                    <a href="{{ route('dashboard') }}" class="text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 px-5 py-2.5 rounded-xl shadow-lg shadow-indigo-150 transition-all hover:-translate-y-0.5">Coba Demo</a>
                </div>

                <!-- Mobile Menu Button -->
                <button type="button" class="md:hidden p-2 text-slate-600 hover:text-indigo-600" id="mobile-menu-btn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div class="hidden md:hidden border-t border-slate-100 bg-white px-4 py-6" id="mobile-menu">
            <div class="flex flex-col gap-4">
                <a href="#fitur" class="text-base font-semibold text-slate-700 hover:text-indigo-600">Fitur Utama</a>
                <a href="#solusi" class="text-base font-semibold text-slate-700 hover:text-indigo-600">Solusi Bisnis</a>
                <a href="{{ route('tentang') }}" class="text-base font-semibold text-slate-700 hover:text-indigo-600">Tentang Kami</a>
                <hr class="border-slate-100 my-1">
                <a href="{{ route('login') }}" class="text-center font-bold text-slate-700 border border-slate-200 py-3 rounded-xl">Masuk</a>
                <a href="{{ route('dashboard') }}" class="text-center font-bold text-white bg-indigo-600 py-3 rounded-xl shadow-lg shadow-indigo-100">Coba Demo</a>
            </div>
        </div>
    </header>

    <!-- Hero Area Section -->
    <section class="relative pt-12 pb-24 lg:pt-20 lg:pb-32 overflow-hidden bg-gradient-to-b from-white via-indigo-50/20 to-white">
        <!-- Floating shapes -->
        <div class="absolute top-1/4 -left-32 w-96 h-96 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
        <div class="absolute top-1/3 -right-32 w-96 h-96 bg-rose-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <!-- Text Content -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 bg-rose-50 border border-rose-100 rounded-full px-4 py-1.5 text-rose-600 text-xs font-extrabold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                        #BikinBisnisMakinManja
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 leading-tight tracking-tight">
                        Kelola Transaksi <br class="hidden sm:inline">
                        <span class="bg-gradient-to-r from-indigo-600 via-violet-600 to-rose-500 bg-clip-text text-transparent">Lebih Cepat, Praktis,</span> <br class="hidden sm:inline">
                        dan Sangat Manja!
                    </h1>

                    <p class="text-lg text-slate-600 max-w-xl mx-auto lg:mx-0 font-medium">
                        Kasir Manja bukan sekedar Point of Sales biasa. Kami hadir untuk membantu UMKM, Restoran, dan Retail berkembang dengan teknologi kasir tercanggih, laporan otomatis 24/7, dan tampilan yang sangat memanjakan mata Anda.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-4">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-8 py-4 bg-indigo-600 text-white font-extrabold text-base rounded-2xl shadow-xl shadow-indigo-250 hover:shadow-indigo-300 hover:bg-indigo-700 transition-all transform hover:-translate-y-1 gap-2">
                            <span>Mulai Coba Gratis</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white text-slate-700 font-extrabold text-base rounded-2xl border-2 border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition-all transform hover:-translate-y-1 gap-2 shadow-sm">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
                            </svg>
                            <span>Masuk Dashboard</span>
                        </a>
                    </div>

                    <!-- Client Trust / Statistics -->
                    <div class="grid grid-cols-3 gap-6 pt-10 border-t border-slate-100 max-w-md mx-auto lg:mx-0">
                        <div>
                            <span class="block text-2xl font-extrabold text-slate-900">10k+</span>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Pelaku UMKM</span>
                        </div>
                        <div>
                            <span class="block text-2xl font-extrabold text-slate-900">99.9%</span>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Uptime Sistem</span>
                        </div>
                        <div>
                            <span class="block text-2xl font-extrabold text-slate-900">2x Lipat</span>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Efisiensi Kerja</span>
                        </div>
                    </div>
                </div>

                <!-- Interactive App Representation Mockup -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-[420px] lg:max-w-none bg-white rounded-3xl shadow-2xl border-4 border-slate-800 overflow-hidden transform rotate-2 hover:rotate-0 transition-transform duration-500 shadow-indigo-100">
                        <!-- Screen Header -->
                        <div class="bg-slate-900 px-4 py-3 flex items-center justify-between text-white border-b border-slate-800">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                            </div>
                            <span class="text-xs font-extrabold text-slate-400">Kasir Manja - POS v1.0</span>
                            <span class="text-xs bg-indigo-600/40 text-indigo-400 px-2 py-0.5 rounded-full font-bold">Online</span>
                        </div>

                        <!-- POS Mock Content -->
                        <div class="bg-slate-55 p-4 grid grid-cols-12 gap-3 min-h-[360px] text-xs">
                            <!-- Left Products Grid -->
                            <div class="col-span-8 space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-slate-800 text-sm">Daftar Menu</span>
                                    <span class="text-indigo-600 font-semibold cursor-pointer">Lihat Semua</span>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="bg-indigo-50/50 p-2.5 rounded-xl border border-indigo-100 text-center">
                                        <div class="w-8 h-8 mx-auto bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold mb-1.5">☕</div>
                                        <span class="block font-bold text-slate-700">Kopi Manja</span>
                                        <span class="text-rose-500 font-extrabold">Rp 18.000</span>
                                    </div>
                                    <div class="bg-rose-50/40 p-2.5 rounded-xl border border-rose-100 text-center">
                                        <div class="w-8 h-8 mx-auto bg-rose-500 rounded-lg flex items-center justify-center text-white font-bold mb-1.5">🍰</div>
                                        <span class="block font-bold text-slate-700">Red Velvet</span>
                                        <span class="text-rose-500 font-extrabold">Rp 22.000</span>
                                    </div>
                                    <div class="bg-amber-50/50 p-2.5 rounded-xl border border-amber-100 text-center">
                                        <div class="w-8 h-8 mx-auto bg-amber-500 rounded-lg flex items-center justify-center text-white font-bold mb-1.5">🍟</div>
                                        <span class="block font-bold text-slate-700">Kentang Gurih</span>
                                        <span class="text-rose-500 font-extrabold">Rp 15.000</span>
                                    </div>
                                    <div class="bg-emerald-50/50 p-2.5 rounded-xl border border-emerald-100 text-center">
                                        <div class="w-8 h-8 mx-auto bg-emerald-500 rounded-lg flex items-center justify-center text-white font-bold mb-1.5">🥤</div>
                                        <span class="block font-bold text-slate-700">Matcha Latte</span>
                                        <span class="text-rose-500 font-extrabold">Rp 20.000</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Cart -->
                            <div class="col-span-4 bg-slate-50 p-3 rounded-2xl border border-slate-100 flex flex-col justify-between">
                                <div class="space-y-2">
                                    <span class="font-extrabold text-slate-800 block border-b border-slate-200 pb-1">Keranjang</span>
                                    <div class="space-y-1">
                                        <div class="flex justify-between text-[10px]">
                                            <span class="text-slate-600">1x Kopi Manja</span>
                                            <span class="font-bold text-slate-800">18k</span>
                                        </div>
                                        <div class="flex justify-between text-[10px]">
                                            <span class="text-slate-600">1x Red Velvet</span>
                                            <span class="font-bold text-slate-800">22k</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="space-y-2 pt-2 border-t border-slate-250">
                                    <div class="flex justify-between font-bold text-slate-800 text-[11px]">
                                        <span>Total:</span>
                                        <span class="text-indigo-600">Rp 40.000</span>
                                    </div>
                                    <button class="w-full bg-rose-500 hover:bg-rose-600 text-white font-bold py-1.5 rounded-lg text-[10px] text-center shadow-md">Bayar</button>
                                </div>
                            </div>
                        </div>

                        <!-- Stats Card Overlay -->
                        <div class="bg-indigo-900 text-white p-4 flex items-center justify-between border-t border-indigo-950">
                            <div>
                                <span class="block text-[10px] text-indigo-300 font-bold uppercase tracking-wider">Omset Hari Ini</span>
                                <span class="text-base font-black">Rp 2.450.000</span>
                            </div>
                            <div class="w-8 h-8 rounded-full bg-indigo-500/20 flex items-center justify-center text-emerald-400 font-bold">
                                📈
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-20 bg-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                <h2 class="text-xs font-black tracking-widest text-indigo-600 uppercase">Fitur Andalan</h2>
                <h3 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Segala Kemudahan Dalam Satu Genggaman</h3>
                <p class="text-slate-600 font-medium">Dirancang khusus untuk meminimalkan kerumitan operasional bisnis Anda. Kurangi beban kerja manual dan nikmati peningkatan performa jualan secara signifikan.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-8 rounded-3xl border border-slate-150 shadow-sm hover:shadow-lg transition-shadow group">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 font-bold mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        ⚡
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Transaksi Kilat & Mudah</h4>
                    <p class="text-slate-600 text-sm leading-relaxed">Antarmuka kasir super responsif yang didesain agar mudah dipahami dalam 5 menit, meminimalkan antrean panjang di gerai Anda.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-8 rounded-3xl border border-slate-150 shadow-sm hover:shadow-lg transition-shadow group">
                    <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-500 font-bold mb-6 group-hover:bg-rose-500 group-hover:text-white transition-colors">
                        📊
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Laporan Keuangan Otomatis</h4>
                    <p class="text-slate-600 text-sm leading-relaxed">Dapatkan grafik pendapatan, laba kotor, produk terlaris, dan performa karyawan secara real-time yang langsung dikirim ke ponsel Anda.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-8 rounded-3xl border border-slate-150 shadow-sm hover:shadow-lg transition-shadow group">
                    <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-500 font-bold mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        📦
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Manajemen Stok Cerdas</h4>
                    <p class="text-slate-600 text-sm leading-relaxed">Notifikasi otomatis saat stok barang menipis. Kelola inventori lintas cabang dengan mudah tanpa takut kehabisan barang.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials / Success Stories -->
    <section id="solusi" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 space-y-6">
                    <h2 class="text-xs font-black tracking-widest text-indigo-600 uppercase">Kisah Sukses</h2>
                    <h3 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Ubah Kisah Bisnis Anda Bersama Kasir Manja</h3>
                    <p class="text-slate-600 font-medium">
                        Ratusan pemilik bisnis kuliner, outlet fashion, dan toko retail telah beralih ke Kasir Manja untuk memajukan usaha mereka. Saatnya Anda menyusul kesuksesan mereka!
                    </p>
                    <div class="pt-4">
                        <a href="https://wa.me/628123456789" target="_blank" class="inline-flex items-center gap-3 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold px-6 py-3.5 rounded-xl shadow-lg shadow-emerald-100 transition-all hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.73-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.97C16.59 1.966 14.12 .942 11.49.942c-5.442 0-9.866 4.372-9.87 9.802 0 1.772.465 3.504 1.35 5.042l-1.01 3.693 3.795-1.012z"></path>
                            </svg>
                            <span>Hubungi Sales Kami</span>
                        </a>
                    </div>
                </div>

                <!-- Testimonial Cards Layout -->
                <div class="lg:col-span-7 grid sm:grid-cols-2 gap-6">
                    <div class="bg-rose-50/50 border border-rose-100 p-8 rounded-3xl space-y-4">
                        <div class="flex items-center gap-1 text-rose-500">
                            ★★★★★
                        </div>
                        <p class="text-slate-700 italic font-medium text-sm">"Semenjak pakai Kasir Manja, antrean di kedai kopi saya berkurang drastis. Laporan keuangan bulanan tidak perlu lagi dihitung manual. Sangat direkomendasikan!"</p>
                        <div>
                            <span class="block font-bold text-slate-800 text-sm">Lina Herlina</span>
                            <span class="text-xs text-rose-600 font-semibold">Pemilik Kopi Manja</span>
                        </div>
                    </div>

                    <div class="bg-indigo-50/50 border border-indigo-100 p-8 rounded-3xl space-y-4 sm:translate-y-6">
                        <div class="flex items-center gap-1 text-indigo-650">
                            ★★★★★
                        </div>
                        <p class="text-slate-700 italic font-medium text-sm">"Aplikasi ini sangat ramah pengguna, bahkan karyawan baru yang gaptek sekalipun bisa menggunakannya hanya dengan sekali lihat. Support-nya juga fast response!"</p>
                        <div>
                            <span class="block font-bold text-slate-800 text-sm">Budi Santoso</span>
                            <span class="text-xs text-indigo-650 font-semibold">Pemilik Roti Manis Budi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Info -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white">
                            🏪
                        </div>
                        <span class="text-lg font-bold text-white tracking-wide">Kasir Manja</span>
                    </div>
                    <p class="text-xs leading-relaxed text-slate-400">
                        Pilihan utama bagi para pengusaha untuk mendigitalisasi transaksi dan mencatat penjualan toko mereka dengan mudah dan manja.
                    </p>
                </div>

                <!-- Products -->
                <div>
                    <h5 class="text-white font-bold text-sm mb-4">Produk</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#" class="hover:text-white transition-colors">Aplikasi POS Kasir</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Manajemen Stok</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Laporan Keuangan</a></li>
                    </ul>
                </div>

                <!-- Company -->
                <div>
                    <h5 class="text-white font-bold text-sm mb-4">Perusahaan</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('tentang') }}" class="hover:text-white transition-colors">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Karir</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Hubungi Kami</a></li>
                    </ul>
                </div>

                <!-- Socials -->
                <div>
                    <h5 class="text-white font-bold text-sm mb-4">Ikuti Kami</h5>
                    <div class="flex gap-4">
                        <a href="#" class="w-8 h-8 bg-slate-800 hover:bg-indigo-600 hover:text-white text-slate-400 rounded-lg flex items-center justify-center transition-colors">
                            f
                        </a>
                        <a href="#" class="w-8 h-8 bg-slate-800 hover:bg-indigo-600 hover:text-white text-slate-400 rounded-lg flex items-center justify-center transition-colors">
                            ig
                        </a>
                        <a href="#" class="w-8 h-8 bg-slate-800 hover:bg-indigo-600 hover:text-white text-slate-400 rounded-lg flex items-center justify-center transition-colors">
                            in
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 mt-12 pt-8 flex flex-col sm:flex-row justify-between items-center text-xs">
                <span>&copy; 2026 Kasir Manja. Hak Cipta Dilindungi Undang-Undang.</span>
                <div class="flex gap-4 mt-4 sm:mt-0">
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile menu toggle script -->
    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>