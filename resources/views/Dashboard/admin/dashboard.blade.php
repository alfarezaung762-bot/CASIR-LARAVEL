@extends('Dashboard.admin.admin-template')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-8">
    <!-- Header Page Title & Subtitle -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Ringkasan Sistem Administrator</h1>
            <p class="text-sm text-slate-500 font-medium font-sans">Selamat datang kembali! Berikut statistik pengelola dan hak akses sistem Anda.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.settings') }}" class="bg-indigo-600 text-white hover:bg-indigo-750 px-4 py-2.5 rounded-xl text-xs font-bold shadow-lg shadow-indigo-150 transition-all">
                ⚙️ Kelola Admin
            </a>
        </div>
    </div>

    <!-- Key Metrics Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <!-- Metric Card 1: Total Admins -->
        <div class="bg-white p-6 rounded-2xl border border-slate-150 shadow-sm hover:shadow-md transition-all group">
            <div class="flex justify-between items-start">
                <div class="space-y-2">
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Total Administrator</span>
                    <span class="text-3xl font-black text-slate-900 block group-hover:text-indigo-600 transition-colors">{{ $totalAdmins }} Pengguna</span>
                </div>
                <div class="w-12 h-12 bg-indigo-50 text-indigo-650 rounded-2xl flex items-center justify-center font-bold text-xl shadow-inner border border-indigo-100/50">
                    👥
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                <span>Pengguna terdaftar di database</span>
            </div>
        </div>

        <!-- Metric Card 2: Super Admins -->
        <div class="bg-white p-6 rounded-2xl border border-slate-150 shadow-sm hover:shadow-md transition-all group">
            <div class="flex justify-between items-start">
                <div class="space-y-2">
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Admin Mutlak</span>
                    <span class="text-3xl font-black text-slate-900 block group-hover:text-rose-500 transition-colors">{{ $absoluteAdmins }} Utama</span>
                </div>
                <div class="w-12 h-12 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center font-bold text-xl shadow-inner border border-rose-100/50">
                    🛡
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                <span>Memiliki akses penuh tanpa batas</span>
            </div>
        </div>

        <!-- Metric Card 3: Sub Admins -->
        <div class="bg-white p-6 rounded-2xl border border-slate-150 shadow-sm hover:shadow-md transition-all group">
            <div class="flex justify-between items-start">
                <div class="space-y-2">
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Admin Kustom</span>
                    <span class="text-3xl font-black text-slate-900 block group-hover:text-amber-500 transition-colors">{{ $subAdmins }} Terbatas</span>
                </div>
                <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center font-bold text-xl shadow-inner border border-amber-100/50">
                    🔒
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                <span>Akses halaman disesuaikan</span>
            </div>
        </div>
    </div>

    <!-- Dashboard Content Details -->
    <div class="grid lg:grid-cols-12 gap-8">
        <!-- Main Admin Logs/Status (Left Side) -->
        <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-slate-150 shadow-sm space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="font-extrabold text-slate-850 text-base">Sistem Peran & Izin</h3>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">Panduan pembagian level akses Administrator Kasir Manja</p>
                </div>
            </div>

            <!-- Beautiful Interactive Information Block -->
            <div class="space-y-4">
                <div class="p-5 bg-indigo-50/40 border border-indigo-100/70 rounded-2xl space-y-2">
                    <h4 class="text-xs font-black text-indigo-750 flex items-center gap-2 uppercase tracking-wide">
                        <span>🛡</span> Level 1: Administrator Mutlak (Core Admin)
                    </h4>
                    <p class="text-xs text-slate-600 font-semibold leading-relaxed">
                        Akun admin mutlak memiliki kontrol penuh atas sistem. Admin mutlak tidak dapat dihapus atau diedit hak aksesnya oleh siapa pun untuk menghindari kegagalan sistem. Admin mutlak bertindak sebagai penanggung jawab utama aplikasi.
                    </p>
                </div>

                <div class="p-5 bg-amber-50/40 border border-amber-100/70 rounded-2xl space-y-2">
                    <h4 class="text-xs font-black text-amber-750 flex items-center gap-2 uppercase tracking-wide">
                        <span>🔒</span> Level 2: Administrator Kustom (Sub Admin)
                    </h4>
                    <p class="text-xs text-slate-600 font-semibold leading-relaxed">
                        Dibuat oleh admin utama sesuai kebutuhan spesifik. Izin akses halaman diatur secara granular (Dashboard dan/atau Pengaturan). Jika akses tidak diberikan, sistem akan secara otomatis melarang masuk dan mengalihkan halaman dengan aman.
                    </p>
                </div>
            </div>
        </div>

        <!-- Recent Registered Admins (Right Side) -->
        <div class="lg:col-span-5 bg-white p-8 rounded-3xl border border-slate-150 shadow-sm space-y-6">
            <h3 class="font-extrabold text-slate-850 text-base">Admin Baru Terdaftar</h3>
            
            <div class="space-y-4">
                @forelse ($recentAdmins as $recent)
                <div class="flex items-center justify-between p-3.5 bg-slate-50 border border-slate-100 rounded-2xl hover:bg-slate-100/50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-indigo-50 text-indigo-650 rounded-xl flex items-center justify-center font-bold text-xs">
                            {{ strtoupper(substr($recent->name, 0, 2)) }}
                        </div>
                        <div>
                            <span class="block font-bold text-slate-800 text-xs">{{ $recent->name }}</span>
                            <span class="block text-[9px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">
                                {{ $recent->is_mutlak ? 'Super Admin' : 'Admin Kustom' }}
                            </span>
                        </div>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold font-sans">
                        {{ $recent->created_at ? $recent->created_at->diffForHumans() : 'Baru' }}
                    </span>
                </div>
                @empty
                <div class="text-center text-xs text-slate-400 py-6">
                    Tidak ada admin lain terdaftar.
                </div>
                @endforelse
            </div>

            <!-- Quick Access Button -->
            <a href="{{ route('admin.settings') }}" class="w-full block text-center border-2 border-dashed border-slate-200 hover:border-slate-350 hover:bg-slate-50 text-slate-500 font-extrabold text-xs py-3.5 rounded-2xl transition-all">
                Kelola Seluruh Admin
            </a>
        </div>
    </div>
</div>
@endsection
