@extends('Dashboard.users.template')

@section('title', 'Kasir POS')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Left Column: Menu Items -->
    <div class="lg:col-span-8 space-y-5">
        <!-- Search & Category Filter -->
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 space-y-3">
            <div class="flex flex-col sm:flex-row gap-3 justify-between items-center">
                <!-- Main Category Tabs -->
                <div class="flex bg-slate-100 p-1 rounded-lg gap-0.5 w-full sm:w-auto">
                    <a href="{{ route('user.pos.index', ['type' => 'all', 'search' => $search]) }}" class="px-4 py-2 rounded-md text-xs font-semibold transition-all {{ $typeFilter === 'all' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                        Semua Menu
                    </a>
                    <a href="{{ route('user.pos.index', ['type' => 'makanan', 'search' => $search]) }}" class="px-4 py-2 rounded-md text-xs font-semibold transition-all {{ $typeFilter === 'makanan' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                        Makanan
                    </a>
                    <a href="{{ route('user.pos.index', ['type' => 'minuman', 'search' => $search]) }}" class="px-4 py-2 rounded-md text-xs font-semibold transition-all {{ $typeFilter === 'minuman' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                        Minuman
                    </a>
                </div>

                <!-- Search Input -->
                <form action="{{ route('user.pos.index') }}" method="GET" class="w-full sm:w-56">
                    <input type="hidden" name="type" value="{{ $typeFilter }}">
                    @if($categoryFilter)
                        <input type="hidden" name="category_id" value="{{ $categoryFilter }}">
                    @endif
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama menu..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[13px] font-normal text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/20">
                        <svg class="absolute left-3 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </div>
                </form>
            </div>

            <!-- Sub-Categories -->
            @if($categories->count() > 0)
                <div class="flex flex-wrap gap-1.5 pt-2 border-t border-slate-100">
                    <a href="{{ route('user.pos.index', ['type' => $typeFilter, 'search' => $search]) }}" class="px-3 py-1.5 rounded-md text-[11px] font-medium transition-all {{ !$categoryFilter ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-50 text-slate-500 hover:bg-slate-100' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        @if($typeFilter === 'all' || $cat->type === $typeFilter)
                            <a href="{{ route('user.pos.index', ['type' => $typeFilter, 'category_id' => $cat->id, 'search' => $search]) }}" class="px-3 py-1.5 rounded-md text-[11px] font-medium transition-all {{ $categoryFilter == $cat->id ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-50 text-slate-500 hover:bg-slate-100' }}">
                                {{ $cat->name }}
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            @forelse($menuItems as $item)
                <div onclick="addToCart({{ json_encode($item) }})" class="bg-white rounded-xl border border-slate-200/80 hover:border-indigo-300 hover:shadow-md transition-all cursor-pointer group overflow-hidden flex flex-col">
                    <!-- Image -->
                    <div class="w-full aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        @if($item->photo_url)
                            <img src="{{ $item->photo_url }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300" alt="{{ $item->name }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-slate-50">
                                <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/>
                                </svg>
                            </div>
                        @endif
                        <!-- Stock Badge -->
                        <span class="absolute top-2 right-2 px-2 py-0.5 rounded text-[10px] font-semibold {{ $item->stock_qty > 5 ? 'bg-emerald-500/90 text-white' : ($item->stock_qty > 0 ? 'bg-amber-500/90 text-white' : 'bg-rose-500/90 text-white') }}">
                            {{ $item->stock_qty }} stok
                        </span>
                    </div>

                    <!-- Info -->
                    <div class="p-3 flex flex-col flex-1">
                        <span class="text-[10px] font-medium text-indigo-500 uppercase tracking-wider mb-0.5">
                            {{ $item->category->name }}
                        </span>
                        <h4 class="font-semibold text-slate-800 text-[13px] leading-snug group-hover:text-indigo-600 transition-colors mb-1">
                            {{ $item->name }}
                        </h4>
                        @if($item->description)
                            <p class="text-[11px] text-slate-400 line-clamp-2 mb-2">{{ $item->description }}</p>
                        @endif

                        <div class="flex items-center justify-between mt-auto pt-2">
                            <span class="text-[13px] font-bold text-slate-800">
                                Rp {{ number_format($item->sell_price, 0, ',', '.') }}
                            </span>
                            <button type="button" class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-10 rounded-xl border border-slate-200 text-center">
                    <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                    <h4 class="text-sm font-semibold text-slate-600 mb-1">Tidak ada produk ditemukan</h4>
                    <p class="text-xs text-slate-400">Coba ubah kata kunci pencarian atau filter kategori.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Right Column: Cart Panel -->
    <div class="lg:col-span-4 bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm sticky top-6 space-y-4">
        <!-- Cart Header -->
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-800">Keranjang</h3>
                <span class="text-[11px] text-slate-400 font-normal">Item yang akan di-checkout</span>
            </div>
            <button onclick="clearCart()" class="text-xs font-medium text-rose-500 hover:text-rose-700 hover:bg-rose-50 px-2.5 py-1 rounded-md transition-colors">
                Kosongkan
            </button>
        </div>

        <!-- Cashier Info -->
        <div class="bg-slate-50 p-3 rounded-lg flex items-center justify-between text-xs">
            <div>
                <span class="text-[10px] text-slate-400 font-medium uppercase block">Kasir Bertugas</span>
                <span class="font-semibold text-slate-700">{{ $currentUser->name }}</span>
            </div>
            <span class="bg-indigo-600 text-white px-2 py-0.5 rounded text-[10px] font-medium">
                {{ $currentRole }}
            </span>
        </div>

        <!-- Cart Items -->
        <div id="cart-items-container" class="space-y-2 max-h-64 overflow-y-auto">
            <div id="empty-cart-msg" class="py-10 text-center text-slate-400 text-xs">
                Keranjang masih kosong.<br>Klik produk di sebelah kiri untuk menambah.
            </div>
        </div>

        <!-- Payment Method -->
        <div class="space-y-2 border-t border-slate-100 pt-3">
            <span class="text-xs font-semibold text-slate-600 block">Metode Pembayaran</span>
            <div class="grid grid-cols-3 gap-1.5">
                <button type="button" onclick="setPaymentMethod('tunai')" id="pm-tunai" class="py-2 rounded-lg border text-xs font-medium transition-all text-center border-indigo-500 bg-indigo-50 text-indigo-700">
                    Tunai
                </button>
                <button type="button" onclick="setPaymentMethod('gopay')" id="pm-gopay" class="py-2 rounded-lg border text-xs font-medium transition-all text-center border-slate-200 text-slate-500 hover:bg-slate-50">
                    GoPay
                </button>
                <button type="button" onclick="setPaymentMethod('qris')" id="pm-qris" class="py-2 rounded-lg border text-xs font-medium transition-all text-center border-slate-200 text-slate-500 hover:bg-slate-50">
                    QRIS
                </button>
            </div>
        </div>

        <!-- Notes -->
        <div>
            <label class="text-xs font-medium text-slate-600 block mb-1">Catatan Pesanan (Opsional)</label>
            <input type="text" id="order-notes" placeholder="Misal: Tanpa gula, es sedikit" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500">
        </div>

        <!-- Total & Checkout -->
        <div class="space-y-3 border-t border-slate-100 pt-3">
            <div class="flex justify-between items-center font-bold text-slate-800 text-sm">
                <span>Total Bayar</span>
                <span class="text-indigo-600 text-lg" id="cart-total-display">Rp 0</span>
            </div>

            <button type="button" id="btn-checkout" onclick="processCheckout()" disabled class="w-full bg-slate-200 text-slate-400 cursor-not-allowed font-semibold py-3 rounded-xl text-sm transition-all text-center">
                Bayar Sekarang
            </button>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div id="receipt-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white w-full max-w-md rounded-xl p-5 shadow-2xl space-y-4 font-mono text-xs">
        <div class="text-center space-y-1 border-b border-dashed border-slate-300 pb-4">
            <h3 class="text-base font-bold font-sans text-slate-900">KASIR MANJA POS</h3>
            <p class="text-[11px] text-slate-500 font-sans">Struk Pembayaran Resmi</p>
            <span class="block text-indigo-600 font-semibold font-sans text-xs" id="rcpt-code">INV-XXXXXX</span>
        </div>

        <div class="space-y-1 text-slate-600 border-b border-dashed border-slate-300 pb-3">
            <div class="flex justify-between"><span>Tanggal:</span><span id="rcpt-date">-</span></div>
            <div class="flex justify-between"><span>Kasir:</span><span id="rcpt-cashier">-</span></div>
            <div class="flex justify-between"><span>Pembayaran:</span><span id="rcpt-method" class="uppercase font-semibold">-</span></div>
        </div>

        <div id="rcpt-items" class="space-y-2 py-2 border-b border-dashed border-slate-300">
            <!-- Items rendered via JS -->
        </div>

        <div class="flex justify-between text-sm font-bold text-slate-900 pt-2">
            <span>TOTAL:</span>
            <span id="rcpt-total">Rp 0</span>
        </div>

        <div class="flex gap-3 pt-3 font-sans">
            <button onclick="window.print()" class="flex-1 bg-indigo-600 text-white font-semibold py-2.5 rounded-lg hover:bg-indigo-700 text-sm transition-colors">
                Cetak Struk
            </button>
            <button onclick="closeReceiptModal()" class="flex-1 bg-slate-100 text-slate-700 font-semibold py-2.5 rounded-lg hover:bg-slate-200 text-sm transition-colors">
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
                btn.className = "py-2 rounded-lg border text-xs font-medium transition-all text-center border-indigo-500 bg-indigo-50 text-indigo-700";
            } else {
                btn.className = "py-2 rounded-lg border text-xs font-medium transition-all text-center border-slate-200 text-slate-500 hover:bg-slate-50";
            }
        });
    }

    function renderCart() {
        const container = document.getElementById('cart-items-container');
        const totalDisplay = document.getElementById('cart-total-display');
        const checkoutBtn = document.getElementById('btn-checkout');

        if (cart.length === 0) {
            container.innerHTML = `
                <div id="empty-cart-msg" class="py-10 text-center text-slate-400 text-xs">
                    Keranjang masih kosong.<br>Klik produk di sebelah kiri untuk menambah.
                </div>
            `;
            totalDisplay.textContent = 'Rp 0';
            checkoutBtn.disabled = true;
            checkoutBtn.className = "w-full bg-slate-200 text-slate-400 cursor-not-allowed font-semibold py-3 rounded-xl text-sm transition-all text-center";
            return;
        }

        let html = '';
        let total = 0;

        cart.forEach(item => {
            const subtotal = item.sell_price * item.qty;
            total += subtotal;

            html += `
                <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-lg">
                    <div class="flex-1 pr-2 min-w-0">
                        <span class="font-semibold text-slate-700 text-xs block truncate">${item.name}</span>
                        <span class="text-[11px] text-slate-400">Rp ${item.sell_price.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="flex items-center bg-white border border-slate-200 rounded-md">
                            <button onclick="updateQty(${item.id}, -1)" class="w-6 h-6 flex items-center justify-center text-slate-400 hover:text-rose-500 text-sm">−</button>
                            <span class="w-6 text-center text-xs font-semibold text-slate-700">${item.qty}</span>
                            <button onclick="updateQty(${item.id}, 1)" class="w-6 h-6 flex items-center justify-center text-slate-400 hover:text-indigo-500 text-sm">+</button>
                        </div>
                        <button onclick="removeFromCart(${item.id})" class="text-slate-300 hover:text-rose-500 p-0.5 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
        checkoutBtn.disabled = false;
        checkoutBtn.className = "w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl text-sm transition-all shadow-sm cursor-pointer text-center";
    }

    function processCheckout() {
        if (cart.length === 0) return;

        const btn = document.getElementById('btn-checkout');
        btn.disabled = true;
        btn.textContent = 'Memproses...';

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
            btn.textContent = 'Bayar Sekarang';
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
