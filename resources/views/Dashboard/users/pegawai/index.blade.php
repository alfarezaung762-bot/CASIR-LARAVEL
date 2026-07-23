@extends('Dashboard.users.template')

@section('title', 'Kelola Pegawai')

@section('content')
<div class="space-y-8">
    <!-- Header Info -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Manajemen Akun Pegawai (Kasir / Pelayan)</h2>
            <p class="text-xs font-semibold text-slate-500 mt-1">Buat ID login dan password khusus untuk staf kasir & pelayan outlet Anda.</p>
        </div>
        <button onclick="document.getElementById('modal-add-pegawai').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold px-5 py-2.5 rounded-xl text-xs transition-all shadow-lg shadow-indigo-600/20 flex items-center gap-2">
            <span>+ Tambah Pegawai Baru</span>
        </button>
    </div>

    <!-- Employees List Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-150 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-900">Daftar Pegawai Terdaftar (Total: {{ $employees->count() }})</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-150 uppercase text-[10px] font-black text-slate-400">
                    <tr>
                        <th class="p-4">Nama Pegawai</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">ID Login (Username)</th>
                        <th class="p-4">Status Akun</th>
                        <th class="p-4">Terakhir Login</th>
                        <th class="p-4">Dibuat Pada</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-semibold">
                    @forelse($employees as $emp)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-4 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 font-black flex items-center justify-center text-xs">
                                    {{ strtoupper(substr($emp->name, 0, 2)) }}
                                </div>
                                <span class="font-extrabold text-slate-900 text-sm">{{ $emp->name }}</span>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase tracking-wider {{ $emp->role === 'kasir' ? 'bg-indigo-100 text-indigo-800 border border-indigo-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                                    {{ $emp->role }}
                                </span>
                            </td>
                            <td class="p-4 font-mono font-bold text-slate-800">
                                {{ $emp->login_id }}
                            </td>
                            <td class="p-4">
                                <form action="{{ route('user.pegawai.toggle', $emp->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold {{ $emp->is_active ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                        {{ $emp->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="p-4 text-slate-400 font-medium">
                                {{ $emp->last_login_at ? $emp->last_login_at->diffForHumans() : 'Belum Pernah' }}
                            </td>
                            <td class="p-4 text-slate-400">
                                {{ $emp->created_at ? $emp->created_at->format('d M Y') : '-' }}
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('user.pegawai.destroy', $emp->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun pegawai ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-extrabold text-xs border border-rose-200">
                                        🗑 Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center text-slate-400 font-semibold">
                                Belum ada pegawai yang didaftarkan. Klik tombol "+ Tambah Pegawai Baru" di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add Pegawai -->
<div id="modal-add-pegawai" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-md rounded-3xl p-6 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-150 pb-3">
            <h3 class="text-lg font-extrabold text-slate-900">+ Akun Pegawai Baru</h3>
            <button onclick="document.getElementById('modal-add-pegawai').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 font-bold text-sm">✕</button>
        </div>

        <form action="{{ route('user.pegawai.store') }}" method="POST" class="space-y-4 text-xs font-semibold text-slate-700">
            @csrf
            <div>
                <label class="block mb-1">Nama Pegawai Lengkap *</label>
                <input type="text" name="name" required placeholder="Misal: Budi Santoso" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
            </div>

            <div>
                <label class="block mb-1">Role Jabatan *</label>
                <select name="role" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                    <option value="kasir">Kasir (Menjalankan POS Checkout)</option>
                    <option value="pelayan">Pelayan (Menjalankan Pesanan)</option>
                </select>
            </div>

            <div>
                <label class="block mb-1">ID Login / Username (Tanpa @) *</label>
                <input type="text" name="login_id" required placeholder="Misal: kasir_budi01" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                <span class="text-[10px] text-slate-400 font-normal mt-1 block">Bebas, unik, tanpa tanda @ dan tanpa spasi.</span>
            </div>

            <div>
                <label class="block mb-1">Password (Minimal 8 Karakter) *</label>
                <input type="password" name="password" required minlength="8" placeholder="••••••••" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-add-pegawai').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold">Batal</button>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold rounded-xl shadow-lg shadow-indigo-600/20">Buat Akun Pegawai</button>
            </div>
        </form>
    </div>
</div>
@endsection
