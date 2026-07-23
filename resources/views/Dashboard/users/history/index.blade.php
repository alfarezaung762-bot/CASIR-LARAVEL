@extends('Dashboard.users.template')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="space-y-8">
    <!-- Header Page & Stats -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Riwayat Penjualan & Transaksi</h2>
            <p class="text-xs font-semibold text-slate-500 mt-1">Daftar transaksi kasir ter-snapshot aman. Filter berdasarkan tanggal, kasir, atau metode bayar.</p>
        </div>
        <div class="flex gap-4 w-full md:w-auto">
            <div class="bg-indigo-50 border border-indigo-100 p-4 rounded-2xl flex-1 md:w-48">
                <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-wider block">Total Transaksi</span>
                <span class="text-xl font-black text-indigo-900">{{ number_format($totalCount) }} TX</span>
            </div>
            <div class="bg-emerald-50 border border-emerald-100 p-4 rounded-2xl flex-1 md:w-56">
                <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block">Omset Terfilter</span>
                <span class="text-xl font-black text-emerald-700">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('user.history.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end text-xs font-bold text-slate-700">
            <div>
                <label class="block mb-1 text-slate-500">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
            </div>

            <div>
                <label class="block mb-1 text-slate-500">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
            </div>

            <div>
                <label class="block mb-1 text-slate-500">Filter Kasir</label>
                <select name="cashier_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                    <option value="">Semua Kasir</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ $cashierId == $emp->id ? 'selected' : '' }}>{{ $emp->name }} ({{ $emp->role }})</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <div class="flex-1">
                    <label class="block mb-1 text-slate-500">Pembayaran</label>
                    <select name="payment_method" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                        <option value="">Semua</option>
                        <option value="tunai" {{ $paymentMethod === 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="gopay" {{ $paymentMethod === 'gopay' ? 'selected' : '' }}>GoPay</option>
                        <option value="qris" {{ $paymentMethod === 'qris' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-extrabold transition-all shadow-md shadow-indigo-600/20 self-end">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- History Transactions Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-150 uppercase text-[10px] font-black text-slate-400">
                    <tr>
                        <th class="p-4">Kode Invoice</th>
                        <th class="p-4">Waktu Transaksi</th>
                        <th class="p-4">Kasir (Snapshot)</th>
                        <th class="p-4">Pembayaran</th>
                        <th class="p-4">Total Amount</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Detail / Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-semibold">
                    @forelse($transactions as $tx)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-4 font-mono font-extrabold text-indigo-600 text-sm">
                                {{ $tx->transaction_code }}
                            </td>
                            <td class="p-4 text-slate-500">
                                {{ $tx->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="p-4">
                                <span class="font-extrabold text-slate-800 block">{{ $tx->cashier_name_snap }}</span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $tx->cashier_role_snap }}</span>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase bg-slate-100 border border-slate-200 text-slate-700">
                                    {{ $tx->payment_method }}
                                </span>
                            </td>
                            <td class="p-4 font-mono font-extrabold text-rose-600 text-sm">
                                Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    {{ strtoupper($tx->status) }}
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-1">
                                <button onclick='viewDetail({{ json_encode($tx) }})' class="px-3 py-1.5 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-xl font-extrabold border border-indigo-200">
                                    🔍 Detail
                                </button>

                                @if($isAdmin)
                                    <form action="{{ route('user.history.softDelete', $tx->id) }}" method="POST" class="inline" onsubmit="return confirm('Pindahkan transaksi ini ke tempat sampah (Soft Delete)?')">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-xl font-extrabold border border-rose-200">
                                            🗑 Soft Delete
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center text-slate-400 font-semibold">
                                Tidak ada data transaksi untuk filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Transaction Detail -->
<div id="modal-tx-detail" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-lg rounded-3xl p-6 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-150 pb-3">
            <div>
                <h3 class="text-base font-extrabold text-slate-900" id="detail-code">INV-XXXXXX</h3>
                <span class="text-[11px] text-slate-400 font-semibold" id="detail-date">-</span>
            </div>
            <button onclick="document.getElementById('modal-tx-detail').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 font-bold text-sm">✕</button>
        </div>

        <div class="space-y-2 text-xs font-semibold text-slate-700 bg-slate-50 p-3.5 rounded-2xl border border-slate-150">
            <div class="flex justify-between"><span>Kasir (Snapshot):</span><span id="detail-cashier" class="font-extrabold">-</span></div>
            <div class="flex justify-between"><span>Metode Pembayaran:</span><span id="detail-method" class="uppercase font-extrabold text-indigo-600">-</span></div>
            <div class="flex justify-between"><span>Catatan:</span><span id="detail-notes">-</span></div>
        </div>

        <div class="space-y-2">
            <span class="text-xs font-extrabold text-slate-800 block">Item Produk Ter-Snapshot:</span>
            <div id="detail-items-list" class="space-y-2 max-h-48 overflow-y-auto pr-1">
                <!-- Rendered via JS -->
            </div>
        </div>

        <div class="flex justify-between items-center border-t border-slate-150 pt-3 text-sm font-black text-slate-900">
            <span>Total Akhir:</span>
            <span class="text-rose-600 text-base" id="detail-total">Rp 0</span>
        </div>
    </div>
</div>

<script>
    function viewDetail(tx) {
        document.getElementById('detail-code').textContent = tx.transaction_code;
        document.getElementById('detail-date').textContent = new Date(tx.created_at).toLocaleString('id-ID');
        document.getElementById('detail-cashier').textContent = tx.cashier_name_snap + ' (' + tx.cashier_role_snap + ')';
        document.getElementById('detail-method').textContent = tx.payment_method;
        document.getElementById('detail-notes').textContent = tx.notes || '-';

        let html = '';
        tx.items.forEach(item => {
            html += `
                <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl border border-slate-100 text-xs">
                    <div>
                        <span class="font-bold text-slate-800 block">${item.item_name_snap}</span>
                        <span class="text-[10px] text-slate-400">${item.qty} x Rp ${parseFloat(item.sell_price_snap).toLocaleString('id-ID')}</span>
                    </div>
                    <span class="font-extrabold font-mono text-slate-900">Rp ${parseFloat(item.subtotal).toLocaleString('id-ID')}</span>
                </div>
            `;
        });

        document.getElementById('detail-items-list').innerHTML = html;
        document.getElementById('detail-total').textContent = 'Rp ' + parseFloat(tx.total_amount).toLocaleString('id-ID');
        document.getElementById('modal-tx-detail').classList.remove('hidden');
    }
</script>
@endsection
