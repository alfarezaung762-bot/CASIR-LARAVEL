@extends('Dashboard.users.template')

@section('title', 'Kelola Menu & Kategori')

@section('content')
<div class="space-y-8">
    <!-- Header Page Info -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Manajemen Menu & Kategori Produk</h2>
            <p class="text-xs font-semibold text-slate-500 mt-1">Kelola harga jual, harga pokok (cost price), stok default, dan auto refresh harian.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="document.getElementById('modal-add-category').classList.remove('hidden')" class="bg-indigo-50 text-indigo-700 hover:bg-indigo-100 font-extrabold px-4 py-2.5 rounded-xl text-xs transition-colors flex items-center gap-2 border border-indigo-200">
                <span>+ Kategori Baru</span>
            </button>
            <button onclick="document.getElementById('modal-add-menu').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold px-5 py-2.5 rounded-xl text-xs transition-all shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                <span>+ Tambah Menu Baru</span>
            </button>
        </div>
    </div>

    <!-- Category Pills Summary & Manage -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
        <h3 class="text-sm font-extrabold text-slate-800 flex items-center gap-2">
            <span>🏷</span> Kategori Terdaftar
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach($categories as $cat)
                <div class="p-3.5 rounded-2xl border flex items-center justify-between {{ $cat->is_default ? 'bg-indigo-50/60 border-indigo-200' : 'bg-slate-50 border-slate-200' }}">
                    <div>
                        <span class="block font-extrabold text-slate-800 text-xs">{{ $cat->name }}</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider {{ $cat->type === 'makanan' ? 'text-amber-600' : 'text-emerald-600' }}">
                            {{ $cat->type }} ({{ $cat->menu_items_count }} Menu)
                        </span>
                    </div>
                    @if($cat->is_default)
                        <span class="text-[10px] bg-indigo-600 text-white font-bold px-2 py-0.5 rounded-md">Induk</span>
                    @else
                        <form action="{{ route('user.menu.category.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold text-xs p-1">✕</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Menu Items Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-150 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-900">Daftar Produk / Menu (Total: {{ $menuItems->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-150 uppercase text-[10px] font-black text-slate-400">
                    <tr>
                        <th class="p-4">Produk</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Harga Modal (Admin Only)</th>
                        <th class="p-4">Harga Jual</th>
                        <th class="p-4">Stok / Default</th>
                        <th class="p-4">Auto Refresh</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-semibold">
                    @forelse($menuItems as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-4 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center font-bold text-lg overflow-hidden border border-slate-200">
                                    @if($item->photo_url)
                                        <img src="{{ $item->photo_url }}" class="w-full h-full object-cover" alt="{{ $item->name }}">
                                    @else
                                        {{ $item->category->type === 'makanan' ? '🍱' : '🥤' }}
                                    @endif
                                </div>
                                <div>
                                    <span class="block font-extrabold text-slate-900 text-sm">{{ $item->name }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium truncate max-w-xs block">{{ $item->description ?: 'Tidak ada deskripsi' }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $item->category->name }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-500 font-mono">
                                Rp {{ number_format($item->cost_price, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-rose-600 font-extrabold font-mono">
                                Rp {{ number_format($item->sell_price, 0, ',', '.') }}
                            </td>
                            <td class="p-4">
                                <span class="font-extrabold {{ $item->stock_qty > 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $item->stock_qty }}</span>
                                <span class="text-slate-400 font-normal"> / {{ $item->stock_default_qty }}</span>
                            </td>
                            <td class="p-4">
                                @if($item->auto_refresh_enabled)
                                    <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md">
                                        ⚡ ON ({{ $item->refresh_time ? substr($item->refresh_time, 0, 5) : '00:00' }})
                                    </span>
                                @else
                                    <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">
                                        OFF
                                    </span>
                                @endif
                            </td>
                            <td class="p-4">
                                <form action="{{ route('user.menu.toggle', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold {{ $item->is_active ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="p-4 text-right space-x-1">
                                <form action="{{ route('user.menu.refresh', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" title="Pulihkan Stok ke Default" class="p-1.5 bg-amber-50 text-amber-700 hover:bg-amber-100 rounded-lg font-extrabold text-xs border border-amber-200">
                                        🔄 Reset Stok
                                    </button>
                                </form>
                                <form action="{{ route('user.menu.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-extrabold text-xs border border-rose-200">
                                        🗑
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-12 text-center text-slate-400 font-semibold">
                                Belum ada menu ditambahkan. Klik tombol "+ Tambah Menu Baru" di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add Menu -->
<div id="modal-add-menu" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-xl rounded-3xl p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-slate-150 pb-3">
            <h3 class="text-lg font-extrabold text-slate-900">+ Tambah Menu Baru</h3>
            <button onclick="document.getElementById('modal-add-menu').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 font-bold text-sm">✕</button>
        </div>

        <form action="{{ route('user.menu.store') }}" method="POST" class="space-y-4 text-xs font-semibold text-slate-700">
            @csrf
            <div>
                <label class="block mb-1">Nama Menu Produk *</label>
                <input type="text" name="name" required placeholder="Misal: Kopi Manja Tubruk" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block mb-1">Kategori *</label>
                    <select name="category_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ strtoupper($cat->type) }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1">URL Foto (Opsional)</label>
                    <input type="url" name="photo_url" placeholder="https://..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block mb-1 text-slate-500">Harga Modal / Cost Price (Hanya Admin) *</label>
                    <input type="number" name="cost_price" required min="0" value="10000" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                </div>
                <div>
                    <label class="block mb-1 text-rose-600 font-bold">Harga Jual / Sell Price *</label>
                    <input type="number" name="sell_price" required min="0" value="18000" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block mb-1">Stok Saat Ini *</label>
                    <input type="number" name="stock_qty" required min="0" value="50" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block mb-1">Stok Default (Pemulihan) *</label>
                    <input type="number" name="stock_default_qty" required min="0" value="50" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <!-- Auto Refresh Stock Toggle & Tooltip -->
            <div class="p-4 bg-indigo-50/70 border border-indigo-100 rounded-2xl space-y-2">
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="auto_refresh_enabled" value="1" class="w-4 h-4 text-indigo-600 rounded">
                        <span class="font-extrabold text-slate-800">Auto Refresh Stok Harian</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <label class="text-[11px] font-bold text-slate-600">Jam Refresh:</label>
                        <input type="time" name="refresh_time" value="00:00" class="px-2 py-1 bg-white border border-indigo-200 rounded-lg text-xs font-bold">
                    </div>
                </div>
                <!-- Tooltip Explanation -->
                <p class="text-[11px] text-indigo-900 leading-relaxed font-medium bg-white/80 p-2.5 rounded-xl border border-indigo-100">
                    💡 <strong>Penjelasan Tooltip:</strong> <em>Jika aktif, stok akan otomatis kembali ke jumlah default setiap hari pada jam yang ditentukan. Jika nonaktif, stok hanya berkurang saat ada transaksi dan tidak pulih otomatis.</em>
                </p>
            </div>

            <div>
                <label class="block mb-1">Deskripsi Menu (Opsional)</label>
                <textarea name="description" rows="2" placeholder="Penjelasan rasa, komposisi..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-add-menu').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold">Batal</button>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold rounded-xl shadow-lg shadow-indigo-600/20">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Add Category -->
<div id="modal-add-category" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-md rounded-3xl p-6 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-150 pb-3">
            <h3 class="text-lg font-extrabold text-slate-900">+ Kategori Produk Baru</h3>
            <button onclick="document.getElementById('modal-add-category').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 font-bold text-sm">✕</button>
        </div>

        <form action="{{ route('user.menu.category.store') }}" method="POST" class="space-y-4 text-xs font-semibold text-slate-700">
            @csrf
            <div>
                <label class="block mb-1">Nama Kategori Sub *</label>
                <input type="text" name="name" required placeholder="Misal: Kopi, Snack, Dessert" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
            </div>

            <div>
                <label class="block mb-1">Tipe Induk Wajib *</label>
                <select name="type" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                    <option value="makanan">🍱 Makanan</option>
                    <option value="minuman">🥤 Minuman</option>
                </select>
                <span class="text-[10px] text-slate-400 font-normal mt-1 block">Setiap kategori baru wajib bermuara pada induk Makanan atau Minuman.</span>
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-add-category').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold">Batal</button>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold rounded-xl shadow-lg shadow-indigo-600/20">Buat Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection
