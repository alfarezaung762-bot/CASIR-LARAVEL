@extends('Dashboard.users.template')

@section('title', 'Pengaturan Toko & System')

@section('content')
<div class="space-y-8 max-w-5xl">
    <!-- Header Page -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Pengaturan System & Retensi Data</h2>
        <p class="text-xs font-semibold text-slate-500 mt-1">Konfigurasi batas simpan riwayat soft delete dan audit trail keamanan toko Anda.</p>
    </div>

    <!-- Retention & Refresh Settings Form -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
        <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2 border-b border-slate-150 pb-4">
            <span>⚙️</span> Konfigurasi Utama Admin
        </h3>

        <form action="{{ route('user.settings.update') }}" method="POST" class="space-y-6 text-xs font-semibold text-slate-700">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Retention Days -->
                <div class="p-5 bg-indigo-50/60 border border-indigo-100 rounded-2xl space-y-3">
                    <label class="block font-extrabold text-slate-900 text-sm">Retensi History Soft-Delete (Hari) *</label>
                    <div class="flex items-center gap-3">
                        <input type="number" name="history_retention_days" required min="1" max="365" value="{{ $retentionDays }}" class="w-32 px-4 py-2.5 bg-white border border-indigo-200 rounded-xl font-bold font-mono text-indigo-900">
                        <span class="font-bold text-slate-600">Hari</span>
                    </div>
                    <p class="text-[11px] text-indigo-800 font-medium leading-relaxed">
                        💡 Transaksi yang telah di-<em>soft delete</em> akan dihapus secara <strong>hard delete permanen</strong> dari database oleh sistem otomatis (cron) setelah melewati batas hari ini.
                    </p>
                </div>

                <!-- Default Refresh Time -->
                <div class="p-5 bg-emerald-50/60 border border-emerald-100 rounded-2xl space-y-3">
                    <label class="block font-extrabold text-slate-900 text-sm">Jam Default Refresh Stok Harian *</label>
                    <div class="flex items-center gap-3">
                        <input type="time" name="default_refresh_time" required value="{{ $defaultRefreshTime }}" class="w-36 px-4 py-2.5 bg-white border border-emerald-200 rounded-xl font-bold font-mono text-emerald-900">
                    </div>
                    <p class="text-[11px] text-emerald-800 font-medium leading-relaxed">
                        💡 Jam acuan pemulihan stok otomatis bagi seluruh produk menu yang mengaktifkan fitur <em>Auto Refresh Stok Harian</em>.
                    </p>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold px-6 py-3 rounded-2xl text-xs transition-all shadow-lg shadow-indigo-600/20">
                    Simpan Perubahan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- Audit Trail & Logs Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Stock Refresh Audit Logs -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <span>🔄</span> Audit Pemulihan Stok (Recent 20)
            </h3>
            <div class="space-y-2 max-h-80 overflow-y-auto pr-1">
                @forelse($stockLogs as $log)
                    <div class="p-3 bg-slate-50 border border-slate-100 rounded-2xl text-xs space-y-1">
                        <div class="flex justify-between font-bold text-slate-800">
                            <span>{{ $log->menuItem ? $log->menuItem->name : 'Menu' }}</span>
                            <span class="uppercase text-[10px] px-2 py-0.5 rounded {{ $log->type === 'auto' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $log->type }}</span>
                        </div>
                        <div class="flex justify-between text-[11px] text-slate-500">
                            <span>Stok: {{ $log->old_qty }} ➔ {{ $log->new_qty }}</span>
                            <span>{{ $log->refreshed_at ? $log->refreshed_at->format('d M H:i') : '' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">Belum ada riwayat refresh stok.</div>
                @endforelse
            </div>
        </div>

        <!-- System Audit Logs -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <span>🛡</span> Log Aksi Keamanan System (Recent 20)
            </h3>
            <div class="space-y-2 max-h-80 overflow-y-auto pr-1">
                @forelse($auditLogs as $audit)
                    <div class="p-3 bg-slate-50 border border-slate-100 rounded-2xl text-xs space-y-1">
                        <div class="flex justify-between font-bold text-slate-800">
                            <span class="uppercase text-indigo-600 font-mono">{{ $audit->action }}</span>
                            <span class="text-[10px] text-slate-400">{{ $audit->created_at ? $audit->created_at->format('d M H:i') : '' }}</span>
                        </div>
                        <div class="text-[11px] text-slate-500 font-medium">
                            Aktor: {{ strtoupper($audit->actor_type) }} (ID: {{ $audit->actor_id }})
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">Belum ada log aksi tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
