@extends('Dashboard.users.template')

@section('title', 'Pengaturan Toko & System')

@section('content')
<div class="space-y-5 max-w-5xl">
    <!-- Header -->
    <div class="bg-white p-5 rounded-xl border border-slate-200/80">
        <h2 class="text-xl font-bold text-slate-800">Pengaturan System</h2>
        <p class="text-[13px] text-slate-500 mt-0.5">Konfigurasi retensi data dan audit trail keamanan toko.</p>
    </div>

    <!-- Settings Form -->
    <div class="bg-white p-5 rounded-xl border border-slate-200/80 space-y-5">
        <h3 class="text-sm font-semibold text-slate-700 pb-3 border-b border-slate-100">Konfigurasi Utama</h3>

        <form action="{{ route('user.settings.update') }}" method="POST" class="space-y-5 text-xs text-slate-700">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Retention Days -->
                <div class="p-4 bg-indigo-50/40 border border-indigo-100 rounded-xl space-y-2.5">
                    <label class="block font-semibold text-slate-800 text-sm">Retensi Soft-Delete (Hari)</label>
                    <div class="flex items-center gap-2">
                        <input type="number" name="history_retention_days" required min="1" max="365" value="{{ $retentionDays }}" class="w-28 px-3 py-2 bg-white border border-indigo-200 rounded-lg font-mono text-[13px] text-indigo-900">
                        <span class="font-medium text-slate-500">Hari</span>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Transaksi yang telah di-soft delete akan dihapus secara permanen dari database setelah melewati batas hari ini.
                    </p>
                </div>

                <!-- Default Refresh Time -->
                <div class="p-4 bg-emerald-50/40 border border-emerald-100 rounded-xl space-y-2.5">
                    <label class="block font-semibold text-slate-800 text-sm">Jam Refresh Stok Harian</label>
                    <div class="flex items-center gap-2">
                        <input type="time" name="default_refresh_time" required value="{{ $defaultRefreshTime }}" class="w-32 px-3 py-2 bg-white border border-emerald-200 rounded-lg font-mono text-[13px] text-emerald-900">
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Jam acuan pemulihan stok otomatis bagi produk yang mengaktifkan fitur Auto Refresh Stok Harian.
                    </p>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg text-xs transition-colors shadow-sm">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- Audit Logs -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <!-- Stock Refresh Logs -->
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 space-y-3">
            <h3 class="text-sm font-semibold text-slate-700">Audit Pemulihan Stok</h3>
            <div class="space-y-1.5 max-h-72 overflow-y-auto">
                @forelse($stockLogs as $log)
                    <div class="p-2.5 bg-slate-50 rounded-lg text-xs space-y-1">
                        <div class="flex justify-between font-medium text-slate-700">
                            <span>{{ $log->menuItem ? $log->menuItem->name : 'Menu' }}</span>
                            <span class="uppercase text-[10px] px-1.5 py-0.5 rounded {{ $log->type === 'auto' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $log->type }}</span>
                        </div>
                        <div class="flex justify-between text-[11px] text-slate-400">
                            <span>Stok: {{ $log->old_qty }} → {{ $log->new_qty }}</span>
                            <span>{{ $log->refreshed_at ? $log->refreshed_at->format('d M H:i') : '' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">Belum ada riwayat refresh stok.</div>
                @endforelse
            </div>
        </div>

        <!-- System Audit Logs -->
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 space-y-3">
            <h3 class="text-sm font-semibold text-slate-700">Log Aksi Keamanan</h3>
            <div class="space-y-1.5 max-h-72 overflow-y-auto">
                @forelse($auditLogs as $audit)
                    <div class="p-2.5 bg-slate-50 rounded-lg text-xs space-y-1">
                        <div class="flex justify-between font-medium text-slate-700">
                            <span class="uppercase text-indigo-600 font-mono text-[11px]">{{ $audit->action }}</span>
                            <span class="text-[10px] text-slate-400">{{ $audit->created_at ? $audit->created_at->format('d M H:i') : '' }}</span>
                        </div>
                        <div class="text-[11px] text-slate-400">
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
