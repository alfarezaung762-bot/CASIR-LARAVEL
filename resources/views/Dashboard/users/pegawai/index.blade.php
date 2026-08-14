@extends('Dashboard.users.template')

@section('title', 'Kelola Pegawai')

@section('content')
<div class="space-y-5">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-5 rounded-xl border border-slate-200/80">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Kelola Pegawai</h2>
            <p class="text-[13px] text-slate-500 mt-0.5">Buat ID login dan password untuk staf kasir & pelayan outlet.</p>
        </div>
        <button onclick="document.getElementById('modal-add-pegawai').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg text-xs transition-colors shadow-sm">
            + Tambah Pegawai
        </button>
    </div>

    <!-- Employees Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h3 class="text-sm font-semibold text-slate-700">Daftar Pegawai ({{ $employees->count() }})</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px] text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3">ID Login</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Terakhir Login</th>
                        <th class="px-4 py-3">Dibuat</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($employees as $emp)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 py-3 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 font-semibold flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($emp->name, 0, 2)) }}
                                </div>
                                <span class="font-semibold text-slate-800 text-sm">{{ $emp->name }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-medium uppercase {{ $emp->role === 'kasir' ? 'bg-indigo-50 text-indigo-600' : 'bg-emerald-50 text-emerald-600' }}">
                                    {{ $emp->role }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono text-slate-700 text-xs">
                                {{ $emp->login_id }}
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('user.pegawai.toggle', $emp->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-medium {{ $emp->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">
                                        {{ $emp->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-slate-400">
                                {{ $emp->last_login_at ? $emp->last_login_at->diffForHumans() : 'Belum Pernah' }}
                            </td>
                            <td class="px-4 py-3 text-slate-400">
                                {{ $emp->created_at ? $emp->created_at->format('d M Y') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('user.pegawai.destroy', $emp->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun pegawai ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-slate-400 hover:text-rose-500 transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-400 text-sm">
                                Belum ada pegawai yang didaftarkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add Pegawai -->
<div id="modal-add-pegawai" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white w-full max-w-md rounded-xl p-5 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="text-base font-bold text-slate-800">Tambah Pegawai Baru</h3>
            <button onclick="document.getElementById('modal-add-pegawai').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('user.pegawai.store') }}" method="POST" class="space-y-3 text-xs text-slate-700">
            @csrf
            <div>
                <label class="block mb-1 font-medium">Nama Lengkap *</label>
                <input type="text" name="name" required placeholder="Misal: Budi Santoso" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[13px]">
            </div>

            <div>
                <label class="block mb-1 font-medium">Role Jabatan *</label>
                <select name="role" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[13px]">
                    <option value="kasir">Kasir (Menjalankan POS Checkout)</option>
                    <option value="pelayan">Pelayan (Menjalankan Pesanan)</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">ID Login / Username *</label>
                <input type="text" name="login_id" required placeholder="Misal: kasir_budi01" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg font-mono text-[13px]">
                <span class="text-[10px] text-slate-400 mt-1 block">Unik, tanpa tanda @ dan tanpa spasi.</span>
            </div>

            <div>
                <label class="block mb-1 font-medium">Password (Min. 8 Karakter) *</label>
                <input type="password" name="password" required minlength="8" placeholder="••••••••" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[13px]">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-add-pegawai').classList.add('hidden')" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg font-medium text-xs hover:bg-slate-200 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-xs transition-colors shadow-sm">Buat Akun</button>
            </div>
        </form>
    </div>
</div>
@endsection
