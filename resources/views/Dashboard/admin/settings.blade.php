@extends('Dashboard.admin.admin-template')

@section('title', 'Pengaturan Admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Administrator</h1>
            <p class="text-sm text-slate-500 font-medium">Kelola akun admin, atur peran, dan konfigurasi akses sistem.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-xs font-bold transition-all inline-flex items-center gap-2">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- Session Alerts -->
    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-100 rounded-2xl p-4 text-rose-705 text-xs font-bold space-y-1">
            <div class="flex items-center gap-2 text-sm text-rose-800">
                <span>⚠️</span>
                <span>Terjadi Kesalahan:</span>
            </div>
            <ul class="list-disc list-inside pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl p-4 flex gap-3 items-center text-xs font-bold">
            <span class="text-sm">✅</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl p-4 flex gap-3 items-center text-xs font-bold">
            <span class="text-sm">⚠️</span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <!-- Admin Profile Card -->
    <div class="bg-white rounded-3xl border border-slate-150 shadow-sm p-8">
        <div class="flex flex-col sm:flex-row gap-6 items-start">
            <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center font-extrabold text-3xl shadow-sm border border-indigo-100">
                🛡
            </div>
            <div class="flex-1 space-y-4 w-full">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Profil Administrator Aktif</h2>
                    <span class="text-xs bg-emerald-50 text-emerald-600 border border-emerald-100 px-2.5 py-0.5 rounded-full font-bold uppercase">
                        Online — {{ Auth::guard('admin')->user()->is_mutlak ? 'Super Admin' : 'Admin Kustom' }}
                    </span>
                </div>

                <form action="{{ route('admin.settings.profile') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', Auth::guard('admin')->user()->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Email Admin</label>
                            <input type="email" name="email" value="{{ old('email', Auth::guard('admin')->user()->email) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Username</label>
                            <input type="text" name="username" value="{{ old('username', Auth::guard('admin')->user()->username) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Peran / Role</label>
                            <input type="text" readonly disabled value="{{ Auth::guard('admin')->user()->is_mutlak ? 'Super Admin (Mutlak)' : 'Admin Kustom' }}" class="w-full bg-slate-100 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none text-slate-500 cursor-not-allowed">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold px-6 py-3 rounded-xl shadow-lg shadow-indigo-150 transition-all hover:-translate-y-0.5 text-sm">
                            Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Manage Admin Accounts Table -->
    <div class="bg-white rounded-3xl border border-slate-150 shadow-sm p-8 space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h3 class="font-extrabold text-slate-850 text-base flex items-center gap-2">
                👥 Daftar Akun Admin
            </h3>
            <button onclick="toggleModal('addAdminModal')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold px-5 py-2.5 rounded-xl shadow-lg shadow-indigo-150 transition-all hover:-translate-y-0.5 text-xs inline-flex items-center gap-2">
                <span>＋</span> Tambah Admin Baru
            </button>
        </div>

        <!-- Admin Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 py-3 px-4">Nama</th>
                        <th class="text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 py-3 px-4">Email / Username</th>
                        <th class="text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 py-3 px-4">Peran</th>
                        <th class="text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 py-3 px-4">Hak Akses Halaman</th>
                        <th class="text-right text-[10px] font-bold uppercase tracking-wider text-slate-400 py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($admins as $adminItem)
                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr($adminItem->name, 0, 2)) }}
                                </div>
                                <span class="font-bold text-slate-800">{{ $adminItem->name }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-slate-650 font-semibold">{{ $adminItem->email }}</div>
                            <div class="text-[10px] text-slate-400 font-bold">@ {{ $adminItem->username }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            @if ($adminItem->is_mutlak)
                                <span class="text-xs bg-indigo-50 text-indigo-600 border border-indigo-100 px-2.5 py-0.5 rounded-full font-bold uppercase">Super Admin</span>
                            @else
                                <span class="text-xs bg-amber-50 text-amber-600 border border-amber-100 px-2.5 py-0.5 rounded-full font-bold uppercase">Admin Kustom</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            @if ($adminItem->is_mutlak)
                                <span class="text-xs text-indigo-600 font-semibold block">Semua Akses (Mutlak)</span>
                            @else
                                <div class="flex flex-wrap gap-1">
                                    @if(in_array('dashboard', $adminItem->accessible_pages ?? []))
                                        <span class="text-[10px] bg-slate-100 text-slate-650 px-2 py-0.5 rounded font-bold uppercase border border-slate-200">Dashboard</span>
                                    @endif
                                    @if(in_array('settings', $adminItem->accessible_pages ?? []))
                                        <span class="text-[10px] bg-slate-100 text-slate-650 px-2 py-0.5 rounded font-bold uppercase border border-slate-200">Pengaturan</span>
                                    @endif
                                    @if(empty($adminItem->accessible_pages))
                                        <span class="text-[10px] bg-rose-50 text-rose-500 px-2 py-0.5 rounded font-bold uppercase border border-rose-100">Tanpa Akses</span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            @if ($adminItem->is_mutlak)
                                <span class="text-xs text-slate-400 font-bold italic select-none">Dilindungi (Sistem)</span>
                            @else
                                <button onclick="toggleModal('editAdminModal-{{ $adminItem->id }}')" class="text-xs text-indigo-600 font-bold hover:underline mr-3">Edit</button>
                                <form action="{{ route('admin.settings.admins.destroy', $adminItem->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus admin ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tambah Admin Modal -->
<div id="addAdminModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full border border-slate-150 shadow-2xl p-6 space-y-6 transform transition-all">
        <div class="flex justify-between items-center">
            <h3 class="font-black text-slate-900 text-lg flex items-center gap-2">
                👤 Tambah Admin Baru
            </h3>
            <button onclick="toggleModal('addAdminModal')" class="text-slate-400 hover:text-slate-600 font-extrabold text-sm">&times;</button>
        </div>
        <form action="{{ route('admin.settings.admins.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</label>
                <input type="text" name="name" required placeholder="Nama Lengkap" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Username</label>
                <input type="text" name="username" required placeholder="username_baru" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Email</label>
                <input type="email" name="email" required placeholder="email@kasirmanja.com" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Izin Akses Halaman</label>
                <div class="space-y-2 bg-slate-50 border border-slate-200 rounded-xl p-3">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="accessible_pages[]" value="dashboard" checked class="w-4 h-4 rounded text-indigo-600 border-slate-300">
                        <span class="text-xs font-bold text-slate-600">Dashboard</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="accessible_pages[]" value="settings" class="w-4 h-4 rounded text-indigo-600 border-slate-300">
                        <span class="text-xs font-bold text-slate-600">Pengaturan Admin</span>
                    </label>
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="toggleModal('addAdminModal')" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-extrabold py-3 rounded-xl text-sm transition-all">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3 rounded-xl text-sm transition-all shadow-md shadow-indigo-150">
                    Simpan Admin
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Admin Modals Loop -->
@foreach ($admins as $adminItem)
@if (!$adminItem->is_mutlak)
<div id="editAdminModal-{{ $adminItem->id }}" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full border border-slate-150 shadow-2xl p-6 space-y-6 transform transition-all">
        <div class="flex justify-between items-center">
            <h3 class="font-black text-slate-900 text-lg flex items-center gap-2">
                ✏️ Edit Admin: {{ $adminItem->name }}
            </h3>
            <button onclick="toggleModal('editAdminModal-{{ $adminItem->id }}')" class="text-slate-400 hover:text-slate-600 font-extrabold text-sm">&times;</button>
        </div>
        <form action="{{ route('admin.settings.admins.update', $adminItem->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</label>
                <input type="text" name="name" value="{{ $adminItem->name }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Username</label>
                <input type="text" name="username" value="{{ $adminItem->username }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Email</label>
                <input type="email" name="email" value="{{ $adminItem->email }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Kata Sandi Baru (Opsional)</label>
                <input type="password" name="password" placeholder="•••••••• (kosongkan jika tidak diubah)" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm font-semibold outline-none focus:border-indigo-600 focus:bg-white transition-all">
            </div>
            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Izin Akses Halaman</label>
                <div class="space-y-2 bg-slate-50 border border-slate-200 rounded-xl p-3">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="accessible_pages[]" value="dashboard" {{ in_array('dashboard', $adminItem->accessible_pages ?? []) ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600 border-slate-300">
                        <span class="text-xs font-bold text-slate-600">Dashboard</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="accessible_pages[]" value="settings" {{ in_array('settings', $adminItem->accessible_pages ?? []) ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600 border-slate-300">
                        <span class="text-xs font-bold text-slate-600">Pengaturan Admin</span>
                    </label>
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="toggleModal('editAdminModal-{{ $adminItem->id }}')" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-extrabold py-3 rounded-xl text-sm transition-all">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3 rounded-xl text-sm transition-all shadow-md shadow-indigo-150">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endforeach

<script>
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.toggle('hidden');
        }
    }
</script>
@endsection
