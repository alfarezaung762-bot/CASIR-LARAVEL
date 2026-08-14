@extends('Dashboard.users.template')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="space-y-5">
    <!-- Header & Stats -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-5 bg-white p-5 rounded-xl border border-slate-200/80">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Riwayat Transaksi</h2>
            <p class="text-[13px] text-slate-500 mt-0.5">Filter berdasarkan tanggal, kasir, atau metode pembayaran.</p>
        </div>
        <div class="flex gap-3 w-full md:w-auto">
            <div class="bg-indigo-50 border border-indigo-100 p-3.5 rounded-xl flex-1 md:w-44">
                <span class="text-[10px] font-medium text-indigo-400 uppercase tracking-wider block">Total Transaksi</span>
                <span class="text-lg font-bold text-indigo-900">{{ number_format($totalCount) }}</span>
            </div>
            <div class="bg-emerald-50 border border-emerald-100 p-3.5 rounded-xl flex-1 md:w-52">
                <span class="text-[10px] font-medium text-emerald-500 uppercase tracking-wider block">Omset Terfilter</span>
                <span class="text-lg font-bold text-emerald-700">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-xl border border-slate-200/80">
        <form action="{{ route('user.history.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end text-xs text-slate-700">
            <div>
                <label class="block mb-1 text-slate-500 font-medium">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[13px]">
            </div>

            <div>
                <label class="block mb-1 text-slate-500 font-medium">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[13px]">
            </div>

            <div>
                <label class="block mb-1 text-slate-500 font-medium">Filter Kasir</label>
                <select name="cashier_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[13px]">
                    <option value="">Semua Kasir</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ $cashierId == $emp->id ? 'selected' : '' }}>{{ $emp->name }} ({{ $emp->role }})</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <div class="flex-1">
                    <label class="block mb-1 text-slate-500 font-medium">Pembayaran</label>
                    <select name="payment_method" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[13px]">
                        <option value="">Semua</option>
                        <option value="tunai" {{ $paymentMethod === 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="gopay" {{ $paymentMethod === 'gopay' ? 'selected' : '' }}>GoPay</option>
                        <option value="qris" {{ $paymentMethod === 'qris' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-semibold transition-colors self-end text-[13px]">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px] text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Kode Invoice</th>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Kasir</th>
                        <th class="px-4 py-3">Pembayaran</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($transactions as $tx)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 py-3 font-mono font-semibold text-indigo-600 text-sm">
                                {{ $tx->transaction_code }}
                            </td>
                            <td class="px-4 py-3 text-slate-500">
                                {{ $tx->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-semibold text-slate-700 block">{{ $tx->cashier_name_snap }}</span>
                                <span class="text-[10px] text-slate-400 uppercase">{{ $tx->cashier_role_snap }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-medium uppercase bg-slate-100 text-slate-600">
                                    {{ $tx->payment_method }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono font-semibold text-slate-800">
                                Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700">
                                    {{ strtoupper($tx->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1">
                                <button onclick='viewDetail({{ json_encode($tx) }})' class="px-2.5 py-1 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-md font-medium text-xs transition-colors">
                                    Detail
                                </button>

                                @if($isAdmin)
                                    <form action="{{ route('user.history.softDelete', $tx->id) }}" method="POST" class="inline" onsubmit="return confirm('Pindahkan transaksi ini ke tempat sampah?')">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 bg-rose-50 text-rose-500 hover:bg-rose-100 rounded-md font-medium text-xs transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-400 text-sm">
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
<div id="modal-tx-detail" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white w-full max-w-lg rounded-xl p-5 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-sm font-bold text-slate-800" id="detail-code">INV-XXXXXX</h3>
                <span class="text-[11px] text-slate-400" id="detail-date">-</span>
            </div>
            <button onclick="document.getElementById('modal-tx-detail').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="space-y-1.5 text-xs text-slate-600 bg-slate-50 p-3 rounded-lg">
            <div class="flex justify-between"><span>Kasir:</span><span id="detail-cashier" class="font-semibold text-slate-700">-</span></div>
            <div class="flex justify-between"><span>Pembayaran:</span><span id="detail-method" class="uppercase font-semibold text-indigo-600">-</span></div>
            <div class="flex justify-between"><span>Catatan:</span><span id="detail-notes">-</span></div>
        </div>

        <div class="space-y-2">
            <span class="text-xs font-semibold text-slate-700 block">Item Produk:</span>
            <div id="detail-items-list" class="space-y-1.5 max-h-48 overflow-y-auto">
                <!-- Rendered via JS -->
            </div>
        </div>

        <div class="flex justify-between items-center border-t border-slate-100 pt-3 text-sm font-bold text-slate-800">
            <span>Total</span>
            <span class="text-indigo-600" id="detail-total">Rp 0</span>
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
                <div class="flex items-center justify-between p-2 bg-slate-50 rounded-lg text-xs">
                    <div>
                        <span class="font-medium text-slate-700 block">${item.item_name_snap}</span>
                        <span class="text-[11px] text-slate-400">${item.qty} x Rp ${parseFloat(item.sell_price_snap).toLocaleString('id-ID')}</span>
                    </div>
                    <span class="font-semibold font-mono text-slate-700">Rp ${parseFloat(item.subtotal).toLocaleString('id-ID')}</span>
                </div>
            `;
        });

        document.getElementById('detail-items-list').innerHTML = html;
        document.getElementById('detail-total').textContent = 'Rp ' + parseFloat(tx.total_amount).toLocaleString('id-ID');
        document.getElementById('modal-tx-detail').classList.remove('hidden');
    }
</script>
@endsection
