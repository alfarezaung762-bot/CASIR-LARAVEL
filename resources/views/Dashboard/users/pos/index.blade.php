@extends('Dashboard.users.template')

@section('title', 'Kasir POS')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Left Column: Menu Items Grid & Filter -->
    <div class="lg:col-span-8 space-y-6">
        <!-- Search & Main Category Tabs -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row gap-4 justify-between items-center">
                <!-- Main Induk Tabs (Semua, Makanan, Minuman) -->
                <div class="flex bg-slate-100 p-1.5 rounded-2xl gap-1 w-full sm:w-auto">
                    <a href="{{ route('user.pos.index', ['type' => 'all', 'search' => $search]) }}" class="px-5 py-2.5 rounded-xl text-xs font-extrabold transition-all {{ $typeFilter === 'all' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-slate-900' }}">
                        Semua Menu
                    </a>
                    <a href="{{ route('user.pos.index', ['type' => 'makanan', 'search' => $search]) }}" class="px-5 py-2.5 rounded-xl text-xs font-extrabold transition-all {{ $typeFilter === 'makanan' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-slate-900' }}">
                        🍱 Makanan
                    </a>
                    <a href="{{ route('user.pos.index', ['type' => 'minuman', 'search' => $search]) }}" class="px-5 py-2.5 rounded-xl text-xs font-extrabold transition-all {{ $typeFilter === 'minuman' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-slate-900' }}">
                        🥤 Minuman
                    </a>
                </div>

                <!-- Search Input Form -->
                <form action="{{ route('user.pos.index') }}" method="GET" class="w-full sm:w-64">
                    <input type="hidden" name="type" value="{{ $typeFilter }}">
                    @if($categoryFilter)
                        <input type="hidden" name="category_id" value="{{ $categoryFilter }}">
                    @endif
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama menu..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                        <span class="absolute left-3.5 top-3 text-slate-400 text-xs">🔍</span>
                    </div>
                </form>
            </div>

            <!-- Sub-Categories Chips -->
            @if($categories->count() > 0)
                <div class="flex flex-wrap gap-2 pt-2 border-t border-slate-100">
                    <a href="{{ route('user.pos.index', ['type' => $typeFilter, 'search' => $search]) }}" class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition-all {{ !$categoryFilter ? 'bg-indigo-100 text-indigo-700 border border-indigo-200' : 'bg-slate-50 text-slate-500 border border-slate-200 hover:bg-slate-100' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        @if($typeFilter === 'all' || $cat->type === $typeFilter)
                            <a href="{{ route('user.pos.index', ['type' => $typeFilter, 'category_id' => $cat->id, 'search' => $search]) }}" class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition-all {{ $categoryFilter == $cat->id ? 'bg-indigo-100 text-indigo-700 border border-indigo-200' : 'bg-slate-50 text-slate-500 border border-slate-200 hover:bg-slate-100' }}">
                                {{ $cat->name }}
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Menu Products Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            @forelse($menuItems as $item)
                <div onclick="addToCart({{ json_encode($item) }})" class="bg-white p-4 rounded-3xl border border-slate-200/80 hover:border-indigo-400 shadow-sm hover:shadow-xl transition-all cursor-pointer group flex flex-col justify-between">
                    <div>
                        <!-- Image or Placeholder -->
                        <div class="w-full h-36 bg-slate-100 rounded-2xl overflow-hidden mb-3 relative flex items-center justify-center text-4xl">
                            @if($item->photo_url)
                                <img src="{{ $item->photo_url }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" alt="{{ $item->name }}">
                            @else
                                <span>{{ $item->category->type === 'makanan' ? '🍱' : '🥤' }}</span>
                            @endif
                            <!-- Stock Badge -->
                            <span class="absolute top-2 right-2 px-2.5 py-1 rounded-full text-[10px] font-black shadow-sm {{ $item->stock_qty > 5 ? 'bg-emerald-500 text-white' : ($item->stock_qty > 0 ? 'bg-amber-500 text-white' : 'bg-rose-500 text-white') }}">
                                Stok: {{ $item->stock_qty }}
                            </span>
                        </div>

                        <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider block mb-1">
                            {{ $item->category->name }}
                        </span>
                        <h4 class="font-extrabold text-slate-900 text-sm mb-1 leading-snug group-hover:text-indigo-600 transition-colors">
                            {{ $item->name }}
                        </h4>
                        @if($item->description)
                            <p class="text-[11px] text-slate-400 font-medium line-clamp-2 mb-2">{{ $item->description }}</p>
                        @endif
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 mt-2">
                        <span class="text-sm font-black text-rose-600">
                            Rp {{ number_format($item->sell_price, 0, ',', '.') }}
                        </span>
                        <button type="button" class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white font-extrabold flex items-center justify-center transition-colors shadow-sm">
                            +
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-12 rounded-3xl border border-slate-200 text-center space-y-3">
                    <span class="text-5xl">🔍</span>
                    <h4 class="text-lg font-bold text-slate-700">Tidak ada produk ditemukan</h4>
                    <p class="text-xs text-slate-400">Coba ubah kata kunci pencarian atau filter kategori Anda.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Right Column: Cart Panel / Cart Drawer -->
    <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-md sticky top-6 space-y-6">
        <!-- Cart Header -->
        <div class="flex items-center justify-between border-b border-slate-150 pb-4">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                    <span>🛒</span> Keranjang
                </h3>
                <span class="text-[11px] text-slate-400 font-semibold block mt-0.5">Item transaksi yang akan di-checkout</span>
            </div>
            <button onclick="clearCart()" class="text-xs font-bold text-rose-500 hover:text-rose-700 bg-rose-50 px-3 py-1.5 rounded-xl border border-rose-100">
                Kosongkan
            </button>
        </div>

        <!-- Cashier Information Snapshot Box (Auto-populated from Login) -->
        <div class="bg-indigo-50/70 p-3.5 rounded-2xl border border-indigo-100 flex items-center justify-between text-xs">
            <div>
                <span class="text-[10px] text-indigo-400 font-bold uppercase block">Kasir Bertugas</span>
                <span class="font-extrabold text-slate-800">{{ $currentUser->name }}</span>
            </div>
            <span class="bg-indigo-600 text-white px-2.5 py-1 rounded-lg font-bold text-[10px]">
                {{ $currentRole }}
            </span>
        </div>

        <!-- Cart Items List Container -->
        <div id="cart-items-container" class="space-y-3 max-h-72 overflow-y-auto pr-1">
            <div id="empty-cart-msg" class="py-12 text-center text-slate-400 text-xs font-semibold">
                Keranjang masih kosong.<br>Klik produk di sebelah kiri untuk menambah.
            </div>
        </div>

        <!-- Payment Method Selection -->
        <div class="space-y-3 border-t border-slate-150 pt-4">
            <span class="text-xs font-extrabold text-slate-700 block">Metode Pembayaran</span>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="setPaymentMethod('tunai')" id="pm-tunai" class="py-2.5 rounded-xl border text-xs font-bold transition-all text-center border-indigo-600 bg-indigo-50 text-indigo-700">
                    💵 Tunai
                </button>
                <button type="button" onclick="setPaymentMethod('gopay')" id="pm-gopay" class="py-2.5 rounded-xl border text-xs font-bold transition-all text-center border-slate-200 text-slate-600 hover:bg-slate-50">
                    💙 GoPay
                </button>
                <button type="button" onclick="setPaymentMethod('qris')" id="pm-qris" class="py-2.5 rounded-xl border text-xs font-bold transition-all text-center border-slate-200 text-slate-600 hover:bg-slate-50">
                    📱 QRIS
                </button>
            </div>
        </div>

        <!-- Notes -->
        <div>
            <label class="text-xs font-extrabold text-slate-700 block mb-1">Catatan Pesanan (Opsional)</label>
            <input type="text" id="order-notes" placeholder="Misal: Tanpa gula, es sedikit" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800">
        </div>

        <!-- Cart Summary & Checkout Action -->
        <div class="space-y-3 border-t border-slate-150 pt-4">
            <div class="flex justify-between items-center font-extrabold text-slate-900 text-base">
                <span>Total Bayar:</span>
                <span class="text-rose-600 font-black text-xl" id="cart-total-display">Rp 0</span>
            </div>

            <button type="button" id="btn-checkout" onclick="processCheckout()" disabled class="w-full bg-slate-300 text-slate-500 cursor-not-allowed font-extrabold py-3.5 rounded-2xl text-sm transition-all shadow-lg text-center flex items-center justify-center gap-2">
                <span>Bayar Sekarang</span>
            </button>
        </div>
    </div>
</div>

<!-- Receipt Printable Modal -->
<div id="receipt-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-md rounded-3xl p-6 shadow-2xl space-y-4 font-mono text-xs">
        <div class="text-center space-y-1 border-b border-dashed border-slate-300 pb-4">
            <h3 class="text-lg font-black font-sans text-slate-900">KASIR MANJA POS</h3>
            <p class="text-[11px] text-slate-500 font-sans">Struk Pembayaran Resmi</p>
            <span class="block text-indigo-600 font-bold font-sans text-xs" id="rcpt-code">INV-XXXXXX</span>
        </div>

        <div class="space-y-1 text-slate-600 border-b border-dashed border-slate-300 pb-3">
            <div class="flex justify-between"><span>Tanggal:</span><span id="rcpt-date">-</span></div>
            <div class="flex justify-between"><span>Kasir:</span><span id="rcpt-cashier">-</span></div>
            <div class="flex justify-between"><span>Pembayaran:</span><span id="rcpt-method" class="uppercase font-bold">-</span></div>
        </div>

        <!-- Item Details -->
        <div id="rcpt-items" class="space-y-2 py-2 border-b border-dashed border-slate-300">
            <!-- Items rendered via JS -->
        </div>

        <!-- Total -->
        <div class="flex justify-between text-sm font-black text-slate-900 pt-2">
            <span>TOTAL:</span>
            <span id="rcpt-total">Rp 0</span>
        </div>

        <!-- Action buttons -->
        <div class="flex gap-3 pt-4 font-sans">
            <button onclick="window.print()" class="flex-1 bg-indigo-600 text-white font-bold py-2.5 rounded-xl hover:bg-indigo-700">
                🖨 Cetak Struk
            </button>
            <button onclick="closeReceiptModal()" class="flex-1 bg-slate-100 text-slate-700 font-bold py-2.5 rounded-xl hover:bg-slate-200">
                Selesai
            </button>
        </div>
    </div>
</div>

<script>
    let cart = [];
    let selectedPaymentMethod = 'tunai';

    function addToCart(item) {
        if (item.stock_qty <= 0) {
            alert("Stok produk '" + item.name + "' sudah habis!");
            return;
        }

        const existing = cart.find(c => c.id === item.id);
        if (existing) {
            if (existing.qty >= item.stock_qty) {
                alert("Jumlah melebihi stok yang tersedia (" + item.stock_qty + ")!");
                return;
            }
            existing.qty++;
        } else {
            cart.push({
                id: item.id,
                name: item.name,
                sell_price: parseFloat(item.sell_price),
                stock_qty: item.stock_qty,
                qty: 1
            });
        }
        renderCart();
    }

    function updateQty(id, delta) {
        const item = cart.find(c => c.id === id);
        if (!item) return;

        item.qty += delta;
        if (item.qty > item.stock_qty) {
            alert("Jumlah melebihi stok yang tersedia (" + item.stock_qty + ")!");
            item.qty = item.stock_qty;
        }
        if (item.qty <= 0) {
            cart = cart.filter(c => c.id !== id);
        }
        renderCart();
    }

    function removeFromCart(id) {
        cart = cart.filter(c => c.id !== id);
        renderCart();
    }

    function clearCart() {
        cart = [];
        renderCart();
    }

    function setPaymentMethod(method) {
        selectedPaymentMethod = method;
        ['tunai', 'gopay', 'qris'].forEach(m => {
            const btn = document.getElementById('pm-' + m);
            if (m === method) {
                btn.className = "py-2.5 rounded-xl border text-xs font-bold transition-all text-center border-indigo-600 bg-indigo-50 text-indigo-700 shadow-sm";
            } else {
                btn.className = "py-2.5 rounded-xl border text-xs font-bold transition-all text-center border-slate-200 text-slate-600 hover:bg-slate-50";
            }
        });
    }

    function renderCart() {
        const container = document.getElementById('cart-items-container');
        const totalDisplay = document.getElementById('cart-total-display');
        const checkoutBtn = document.getElementById('btn-checkout');

        if (cart.length === 0) {
            container.innerHTML = `
                <div id="empty-cart-msg" class="py-12 text-center text-slate-400 text-xs font-semibold">
                    Keranjang masih kosong.<br>Klik produk di sebelah kiri untuk menambah.
                </div>
            `;
            totalDisplay.textContent = 'Rp 0';
            checkoutBtn.disabled = true;
            checkoutBtn.className = "w-full bg-slate-200 text-slate-400 cursor-not-allowed font-extrabold py-3.5 rounded-2xl text-sm transition-all text-center";
            return;
        }

        let html = '';
        let total = 0;

        cart.forEach(item => {
            const subtotal = item.sell_price * item.qty;
            total += subtotal;

            html += `
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-2xl border border-slate-100">
                    <div class="flex-1 pr-2">
                        <span class="font-extrabold text-slate-800 text-xs block leading-snug">${item.name}</span>
                        <span class="text-[11px] text-rose-600 font-bold">Rp ${item.sell_price.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex items-center bg-white border border-slate-200 rounded-xl px-1">
                            <button onclick="updateQty(${item.id}, -1)" class="w-6 h-6 flex items-center justify-center text-slate-500 font-black hover:text-rose-600">-</button>
                            <span class="w-6 text-center text-xs font-extrabold text-slate-800">${item.qty}</span>
                            <button onclick="updateQty(${item.id}, 1)" class="w-6 h-6 flex items-center justify-center text-slate-500 font-black hover:text-indigo-600">+</button>
                        </div>
                        <button onclick="removeFromCart(${item.id})" class="text-slate-400 hover:text-rose-600 p-1 font-bold text-xs">✕</button>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
        checkoutBtn.disabled = false;
        checkoutBtn.className = "w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3.5 rounded-2xl text-sm transition-all shadow-lg shadow-indigo-600/25 cursor-pointer text-center";
    }

    function processCheckout() {
        if (cart.length === 0) return;

        const btn = document.getElementById('btn-checkout');
        btn.disabled = true;
        btn.innerHTML = '<span>Memproses Transaksi...</span>';

        const payload = {
            items: cart.map(i => ({ id: i.id, qty: i.qty })),
            payment_method: selectedPaymentMethod,
            notes: document.getElementById('order-notes').value
        };

        fetch("{{ route('user.pos.checkout') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showReceipt(data.transaction);
                clearCart();
                document.getElementById('order-notes').value = '';
            } else {
                alert("Gagal: " + data.message);
            }
        })
        .catch(err => {
            alert("Terjadi kesalahan sistem.");
            console.error(err);
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<span>Bayar Sekarang</span>';
        });
    }

    function showReceipt(tx) {
        document.getElementById('rcpt-code').textContent = tx.transaction_code;
        document.getElementById('rcpt-date').textContent = new Date(tx.created_at).toLocaleString('id-ID');
        document.getElementById('rcpt-cashier').textContent = tx.cashier_name_snap + ' (' + tx.cashier_role_snap + ')';
        document.getElementById('rcpt-method').textContent = tx.payment_method;

        let itemsHtml = '';
        tx.items.forEach(item => {
            itemsHtml += `
                <div class="flex justify-between">
                    <span>${item.qty}x ${item.item_name_snap}</span>
                    <span>Rp ${parseFloat(item.subtotal).toLocaleString('id-ID')}</span>
                </div>
            `;
        });

        document.getElementById('rcpt-items').innerHTML = itemsHtml;
        document.getElementById('rcpt-total').textContent = 'Rp ' + parseFloat(tx.total_amount).toLocaleString('id-ID');

        document.getElementById('receipt-modal').classList.remove('hidden');
    }

    function closeReceiptModal() {
        document.getElementById('receipt-modal').classList.add('hidden');
        window.location.reload();
    }
</script>
@endsection
