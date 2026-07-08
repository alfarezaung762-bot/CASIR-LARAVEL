@extends('Dashboard.admin.admin-template')

@section('title', 'Pengaturan Admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Administrator</h1>
            <p class="text-sm text-slate-500 font-medium">Kelola akun admin, atur peran, dan konfigurasi sistem kasir.</p>
        </div>
        <a href="{{ route('login') }}" class="bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-xs font-bold transition-all inline-flex items-center gap-2">
            ← Kembali ke Login Admin
        </a>
    </div>

    <!-- Admin Profile Card -->
    <div class="bg-white rounded-3xl border border-slate-150 shadow-sm p-8">
        <div class="flex flex-col sm:flex-row gap-6 items-start">
            <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center font-extrabold text-3xl shadow-sm border border-indigo-100">
                🛡
            </div>
            <div class="flex-1 space-y-4">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Profil Administrator Aktif</h2>
                    <span class="text-xs bg-emerald-50 text-emerald-600 border border-emerald-100 px-2.5 py-0.5 rounded-full font-bold uppercase">Online — Super Admin</span>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</label>
                        <input type="text" value="Reza Alfareza" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Email Admin</label>
                        <input type="email" value="admin@kasirmanja.com" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Username</label>
                        <input type="text" value="admin_manja" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Peran / Role</label>
                        <select class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
                            <option selected>Super Admin</option>
                            <option>Manager</option>
                            <option>Kasir Senior</option>
                        </select>
                    </div>
                </div>

                <div class="pt-2">
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold px-6 py-3 rounded-xl shadow-lg shadow-indigo-150 transition-all hover:-translate-y-0.5 text-sm">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Section -->
    <div class="bg-white rounded-3xl border border-slate-150 shadow-sm p-8 space-y-6">
        <h3 class="font-extrabold text-slate-850 text-base flex items-center gap-2">
            🔒 Ubah Kata Sandi Admin
        </h3>
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Sandi Lama</label>
                <input type="password" placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Sandi Baru</label>
                <input type="password" placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Konfirmasi Sandi Baru</label>
                <input type="password" placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
        </div>
        <button class="bg-slate-800 hover:bg-slate-900 text-white font-extrabold px-6 py-3 rounded-xl shadow-md transition-all hover:-translate-y-0.5 text-sm">
            Perbarui Kata Sandi
        </button>
    </div>

    <!-- Manage Admin Accounts Table -->
    <div class="bg-white rounded-3xl border border-slate-150 shadow-sm p-8 space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h3 class="font-extrabold text-slate-850 text-base flex items-center gap-2">
                👥 Daftar Akun Admin
            </h3>
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold px-5 py-2.5 rounded-xl shadow-lg shadow-indigo-150 transition-all hover:-translate-y-0.5 text-xs inline-flex items-center gap-2">
                <span>＋</span> Tambah Admin Baru
            </button>
        </div>

        <!-- Admin Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 py-3 px-4">Nama</th>
                        <th class="text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 py-3 px-4">Email</th>
                        <th class="text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 py-3 px-4">Peran</th>
                        <th class="text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 py-3 px-4">Status</th>
                        <th class="text-right text-[10px] font-bold uppercase tracking-wider text-slate-400 py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Row 1 -->
                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center font-bold text-xs">RA</div>
                                <span class="font-bold text-slate-800">Reza Alfareza</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-medium">admin@kasirmanja.com</td>
                        <td class="py-3.5 px-4"><span class="text-xs bg-indigo-50 text-indigo-600 border border-indigo-100 px-2 py-0.5 rounded-full font-bold">Super Admin</span></td>
                        <td class="py-3.5 px-4"><span class="text-xs bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold">Aktif</span></td>
                        <td class="py-3.5 px-4 text-right">
                            <button class="text-xs text-indigo-600 font-bold hover:underline mr-3">Edit</button>
                            <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-rose-50 text-rose-500 rounded-lg flex items-center justify-center font-bold text-xs">BS</div>
                                <span class="font-bold text-slate-800">Budi Santoso</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-medium">budi@kasirmanja.com</td>
                        <td class="py-3.5 px-4"><span class="text-xs bg-amber-50 text-amber-600 border border-amber-100 px-2 py-0.5 rounded-full font-bold">Manager</span></td>
                        <td class="py-3.5 px-4"><span class="text-xs bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold">Aktif</span></td>
                        <td class="py-3.5 px-4 text-right">
                            <button class="text-xs text-indigo-600 font-bold hover:underline mr-3">Edit</button>
                            <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                        </td>
                    </tr>
                    <!-- Row 3 -->
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center font-bold text-xs">LH</div>
                                <span class="font-bold text-slate-800">Lina Herlina</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-medium">lina@kasirmanja.com</td>
                        <td class="py-3.5 px-4"><span class="text-xs bg-slate-100 text-slate-600 border border-slate-200 px-2 py-0.5 rounded-full font-bold">Kasir Senior</span></td>
                        <td class="py-3.5 px-4"><span class="text-xs bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full font-bold">Nonaktif</span></td>
                        <td class="py-3.5 px-4 text-right">
                            <button class="text-xs text-indigo-600 font-bold hover:underline mr-3">Edit</button>
                            <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
