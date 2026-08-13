@extends('Dashboard.users.template')

@section('title', 'Kelola Menu & Kategori')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<style>
    /* Photo Upload Component */
    .photo-upload-zone {
        position: relative;
        width: 100%;
        aspect-ratio: 1/1;
        max-width: 200px;
        border: 2px dashed #CBD5E1;
        border-radius: 1rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #F8FAFC;
        overflow: hidden;
    }
    .photo-upload-zone:hover {
        border-color: #6366F1;
        background: #EEF2FF;
    }
    .photo-upload-zone.has-photo {
        border-style: solid;
        border-color: #6366F1;
    }
    .photo-upload-zone img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        inset: 0;
    }
    .photo-upload-zone .overlay-actions {
        position: absolute;
        inset: 0;
        background: rgba(15,23,42,0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        opacity: 0;
        transition: opacity 0.2s;
    }
    .photo-upload-zone:hover .overlay-actions {
        opacity: 1;
    }
    .upload-progress-bar {
        height: 4px;
        background: #E2E8F0;
        border-radius: 2px;
        overflow: hidden;
        width: 100%;
    }
    .upload-progress-bar .bar {
        height: 100%;
        background: linear-gradient(90deg, #6366F1, #818CF8);
        border-radius: 2px;
        transition: width 0.3s ease;
    }

    /* Cropper Modal */
    .cropper-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 60;
        background: rgba(15,23,42,0.85);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .cropper-container-inner {
        background: white;
        border-radius: 1.5rem;
        padding: 1.5rem;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    }
    .cropper-container-inner img {
        max-width: 100%;
        display: block;
    }
</style>
@endpush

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
                                <button onclick="openEditModal({{ json_encode($item) }})" class="p-1.5 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-lg font-extrabold text-xs border border-indigo-200" title="Edit Menu">
                                    ✏️ Edit
                                </button>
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

<!-- ================================================================ -->
<!-- MODAL: Tambah Menu Baru -->
<!-- ================================================================ -->
<div id="modal-add-menu" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-2xl rounded-3xl p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-slate-150 pb-3">
            <h3 class="text-lg font-extrabold text-slate-900">+ Tambah Menu Baru</h3>
            <button onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600 font-bold text-sm">✕</button>
        </div>

        <form action="{{ route('user.menu.store') }}" method="POST" id="form-add-menu" class="space-y-4 text-xs font-semibold text-slate-700">
            @csrf

            <!-- Foto Upload + Nama dalam satu baris -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Foto Upload Zone -->
                <div class="sm:col-span-1">
                    <label class="block mb-2 font-extrabold text-slate-800">Foto Produk</label>
                    <div class="photo-upload-zone" id="add-photo-zone" onclick="document.getElementById('add-photo-input').click()">
                        <div id="add-photo-placeholder" class="text-center p-3">
                            <span class="text-3xl block mb-1">📷</span>
                            <span class="text-[10px] text-slate-400 font-bold block">Klik untuk upload</span>
                            <span class="text-[10px] text-slate-300 block">1:1 (Maks 2MB)</span>
                        </div>
                        <img id="add-photo-preview" class="hidden" alt="Preview">
                        <div class="overlay-actions" id="add-photo-overlay" style="display:none">
                            <button type="button" onclick="event.stopPropagation(); document.getElementById('add-photo-input').click()" class="px-2 py-1 bg-white/90 text-slate-700 rounded-lg text-[10px] font-bold">Ganti</button>
                            <button type="button" onclick="event.stopPropagation(); removePhoto('add')" class="px-2 py-1 bg-rose-500 text-white rounded-lg text-[10px] font-bold">Hapus</button>
                        </div>
                    </div>
                    <input type="file" id="add-photo-input" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="handlePhotoSelect(event, 'add')">
                    <input type="hidden" name="photo_url" id="add-photo-url">
                    <!-- Upload Progress -->
                    <div id="add-upload-status" class="mt-2 hidden">
                        <div class="upload-progress-bar"><div class="bar" id="add-progress-bar" style="width:0%"></div></div>
                        <span class="text-[10px] text-indigo-600 font-bold mt-1 block" id="add-upload-text">Mengupload...</span>
                    </div>
                </div>

                <!-- Nama + Kategori -->
                <div class="sm:col-span-2 space-y-3">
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
                            <label class="block mb-1 text-slate-500">Harga Modal / Cost Price *</label>
                            <input type="number" name="cost_price" required min="0" value="10000" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="block mb-1 text-rose-600 font-bold">Harga Jual / Sell Price *</label>
                        <input type="number" name="sell_price" required min="0" value="18000" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                    </div>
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
                <button type="button" onclick="closeAddModal()" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold">Batal</button>
                <button type="submit" id="btn-add-submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold rounded-xl shadow-lg shadow-indigo-600/20">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>

<!-- ================================================================ -->
<!-- MODAL: Edit Menu -->
<!-- ================================================================ -->
<div id="modal-edit-menu" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-2xl rounded-3xl p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b border-slate-150 pb-3">
            <h3 class="text-lg font-extrabold text-slate-900">✏️ Edit Menu</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 font-bold text-sm">✕</button>
        </div>

        <form id="form-edit-menu" method="POST" class="space-y-4 text-xs font-semibold text-slate-700">
            @csrf
            @method('PUT')

            <!-- Foto Upload + Nama dalam satu baris -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Foto Upload Zone -->
                <div class="sm:col-span-1">
                    <label class="block mb-2 font-extrabold text-slate-800">Foto Produk</label>
                    <div class="photo-upload-zone" id="edit-photo-zone" onclick="document.getElementById('edit-photo-input').click()">
                        <div id="edit-photo-placeholder" class="text-center p-3">
                            <span class="text-3xl block mb-1">📷</span>
                            <span class="text-[10px] text-slate-400 font-bold block">Klik untuk upload</span>
                            <span class="text-[10px] text-slate-300 block">1:1 (Maks 2MB)</span>
                        </div>
                        <img id="edit-photo-preview" class="hidden" alt="Preview">
                        <div class="overlay-actions" id="edit-photo-overlay" style="display:none">
                            <button type="button" onclick="event.stopPropagation(); document.getElementById('edit-photo-input').click()" class="px-2 py-1 bg-white/90 text-slate-700 rounded-lg text-[10px] font-bold">Ganti</button>
                            <button type="button" onclick="event.stopPropagation(); removePhoto('edit')" class="px-2 py-1 bg-rose-500 text-white rounded-lg text-[10px] font-bold">Hapus</button>
                        </div>
                    </div>
                    <input type="file" id="edit-photo-input" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="handlePhotoSelect(event, 'edit')">
                    <input type="hidden" name="photo_url" id="edit-photo-url">
                    <!-- Upload Progress -->
                    <div id="edit-upload-status" class="mt-2 hidden">
                        <div class="upload-progress-bar"><div class="bar" id="edit-progress-bar" style="width:0%"></div></div>
                        <span class="text-[10px] text-indigo-600 font-bold mt-1 block" id="edit-upload-text">Mengupload...</span>
                    </div>
                </div>

                <!-- Nama + Kategori -->
                <div class="sm:col-span-2 space-y-3">
                    <div>
                        <label class="block mb-1">Nama Menu Produk *</label>
                        <input type="text" name="name" id="edit-name" required placeholder="Misal: Kopi Manja Tubruk" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block mb-1">Kategori *</label>
                            <select name="category_id" id="edit-category" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }} ({{ strtoupper($cat->type) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-1 text-slate-500">Harga Modal / Cost Price *</label>
                            <input type="number" name="cost_price" id="edit-cost-price" required min="0" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="block mb-1 text-rose-600 font-bold">Harga Jual / Sell Price *</label>
                        <input type="number" name="sell_price" id="edit-sell-price" required min="0" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block mb-1">Stok Saat Ini *</label>
                    <input type="number" name="stock_qty" id="edit-stock-qty" required min="0" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block mb-1">Stok Default (Pemulihan) *</label>
                    <input type="number" name="stock_default_qty" id="edit-stock-default" required min="0" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <!-- Auto Refresh Stock Toggle -->
            <div class="p-4 bg-indigo-50/70 border border-indigo-100 rounded-2xl space-y-2">
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="auto_refresh_enabled" id="edit-auto-refresh" value="1" class="w-4 h-4 text-indigo-600 rounded">
                        <span class="font-extrabold text-slate-800">Auto Refresh Stok Harian</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <label class="text-[11px] font-bold text-slate-600">Jam Refresh:</label>
                        <input type="time" name="refresh_time" id="edit-refresh-time" value="00:00" class="px-2 py-1 bg-white border border-indigo-200 rounded-lg text-xs font-bold">
                    </div>
                </div>
                <p class="text-[11px] text-indigo-900 leading-relaxed font-medium bg-white/80 p-2.5 rounded-xl border border-indigo-100">
                    💡 <strong>Penjelasan Tooltip:</strong> <em>Jika aktif, stok akan otomatis kembali ke jumlah default setiap hari pada jam yang ditentukan.</em>
                </p>
            </div>

            <div>
                <label class="block mb-1">Deskripsi Menu (Opsional)</label>
                <textarea name="description" id="edit-description" rows="2" placeholder="Penjelasan rasa, komposisi..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold">Batal</button>
                <button type="submit" id="btn-edit-submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold rounded-xl shadow-lg shadow-indigo-600/20">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ================================================================ -->
<!-- MODAL: Cropper (Crop 1:1) -->
<!-- ================================================================ -->
<div id="modal-cropper" class="hidden">
    <div class="cropper-modal-overlay">
        <div class="cropper-container-inner">
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-sm font-extrabold text-slate-900">✂️ Crop Foto (1:1)</h4>
                <button onclick="cancelCrop()" class="text-slate-400 hover:text-slate-600 font-bold text-sm">✕</button>
            </div>
            <div style="max-height: 400px; overflow: hidden;">
                <img id="cropper-image" src="" alt="Crop" style="max-width:100%">
            </div>
            <div class="flex justify-between items-center mt-4">
                <div class="flex gap-2">
                    <button type="button" onclick="cropperInstance.rotate(-90)" class="px-3 py-1.5 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold hover:bg-slate-200">↺ Putar</button>
                    <button type="button" onclick="cropperInstance.reset()" class="px-3 py-1.5 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold hover:bg-slate-200">↻ Reset</button>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="cancelCrop()" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="button" onclick="applyCrop()" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-600/20">Terapkan & Upload</button>
                </div>
            </div>
        </div>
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

<!-- Cropper.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

<script>
    // ==============================
    // State Management
    // ==============================
    let cropperInstance = null;
    let currentUploadTarget = 'add'; // 'add' or 'edit'
    const UPLOAD_URL = "{{ route('user.cloudinary.upload') }}";
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB

    // ==============================
    // Photo Upload Handlers
    // ==============================
    function handlePhotoSelect(event, target) {
        const file = event.target.files[0];
        if (!file) return;

        // Validate file type
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            alert('Format file tidak didukung. Gunakan JPG, PNG, atau WebP.');
            event.target.value = '';
            return;
        }

        // Validate file size
        if (file.size > MAX_FILE_SIZE) {
            alert('Ukuran file terlalu besar. Maksimal 2MB.');
            event.target.value = '';
            return;
        }

        currentUploadTarget = target;

        // Read file and open cropper
        const reader = new FileReader();
        reader.onload = function(e) {
            openCropper(e.target.result);
        };
        reader.readAsDataURL(file);
    }

    function openCropper(imageSrc) {
        const modal = document.getElementById('modal-cropper');
        const img = document.getElementById('cropper-image');

        // Destroy existing cropper
        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }

        img.src = imageSrc;
        modal.classList.remove('hidden');

        // Initialize Cropper.js after image loads
        img.onload = function() {
            cropperInstance = new Cropper(img, {
                aspectRatio: 1,
                viewMode: 2,
                dragMode: 'move',
                autoCropArea: 0.9,
                responsive: true,
                guides: true,
                center: true,
                highlight: true,
                background: true,
                cropBoxResizable: true,
                cropBoxMovable: true,
            });
        };
    }

    function cancelCrop() {
        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }
        document.getElementById('modal-cropper').classList.add('hidden');
        // Reset file input
        document.getElementById(currentUploadTarget + '-photo-input').value = '';
    }

    function applyCrop() {
        if (!cropperInstance) return;

        // Get cropped canvas with 1:1 ratio, max 800x800px
        const canvas = cropperInstance.getCroppedCanvas({
            width: 800,
            height: 800,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });

        const base64 = canvas.toDataURL('image/jpeg', 0.85);

        // Close cropper modal
        cropperInstance.destroy();
        cropperInstance = null;
        document.getElementById('modal-cropper').classList.add('hidden');

        // Show preview immediately
        setPhotoPreview(currentUploadTarget, base64);

        // Upload to Cloudinary
        uploadToCloudinary(base64, currentUploadTarget);
    }

    function setPhotoPreview(target, src) {
        const zone = document.getElementById(target + '-photo-zone');
        const preview = document.getElementById(target + '-photo-preview');
        const placeholder = document.getElementById(target + '-photo-placeholder');
        const overlay = document.getElementById(target + '-photo-overlay');

        preview.src = src;
        preview.classList.remove('hidden');
        placeholder.style.display = 'none';
        overlay.style.display = 'flex';
        zone.classList.add('has-photo');
    }

    function removePhoto(target) {
        const zone = document.getElementById(target + '-photo-zone');
        const preview = document.getElementById(target + '-photo-preview');
        const placeholder = document.getElementById(target + '-photo-placeholder');
        const overlay = document.getElementById(target + '-photo-overlay');
        const urlInput = document.getElementById(target + '-photo-url');
        const fileInput = document.getElementById(target + '-photo-input');
        const statusEl = document.getElementById(target + '-upload-status');

        preview.src = '';
        preview.classList.add('hidden');
        placeholder.style.display = 'block';
        overlay.style.display = 'none';
        zone.classList.remove('has-photo');
        urlInput.value = '';
        fileInput.value = '';
        statusEl.classList.add('hidden');
    }

    function uploadToCloudinary(base64, target) {
        const statusEl = document.getElementById(target + '-upload-status');
        const progressBar = document.getElementById(target + '-progress-bar');
        const uploadText = document.getElementById(target + '-upload-text');
        const submitBtn = document.getElementById('btn-' + target + '-submit');

        // Show progress
        statusEl.classList.remove('hidden');
        progressBar.style.width = '20%';
        uploadText.textContent = 'Mengupload ke Cloudinary...';
        uploadText.className = 'text-[10px] text-indigo-600 font-bold mt-1 block';
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');

        // Animate progress
        let progress = 20;
        const progressInterval = setInterval(() => {
            if (progress < 85) {
                progress += Math.random() * 10;
                progressBar.style.width = Math.min(progress, 85) + '%';
            }
        }, 300);

        fetch(UPLOAD_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ image: base64 }),
        })
        .then(res => res.json())
        .then(data => {
            clearInterval(progressInterval);
            if (data.success) {
                progressBar.style.width = '100%';
                uploadText.textContent = '✓ Upload berhasil!';
                uploadText.className = 'text-[10px] text-emerald-600 font-bold mt-1 block';
                document.getElementById(target + '-photo-url').value = data.url;

                // Hide progress after a short delay
                setTimeout(() => {
                    statusEl.classList.add('hidden');
                }, 2000);
            } else {
                progressBar.style.width = '0%';
                uploadText.textContent = '✗ Gagal: ' + data.message;
                uploadText.className = 'text-[10px] text-rose-600 font-bold mt-1 block';
            }
        })
        .catch(err => {
            clearInterval(progressInterval);
            progressBar.style.width = '0%';
            uploadText.textContent = '✗ Error koneksi. Coba lagi.';
            uploadText.className = 'text-[10px] text-rose-600 font-bold mt-1 block';
            console.error('Cloudinary upload error:', err);
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        });
    }

    // ==============================
    // Modal Handlers
    // ==============================
    function closeAddModal() {
        document.getElementById('modal-add-menu').classList.add('hidden');
        removePhoto('add');
        document.getElementById('form-add-menu').reset();
    }

    function openEditModal(item) {
        const form = document.getElementById('form-edit-menu');
        form.action = '/user/menu/' + item.id;

        document.getElementById('edit-name').value = item.name;
        document.getElementById('edit-category').value = item.category_id;
        document.getElementById('edit-cost-price').value = parseFloat(item.cost_price);
        document.getElementById('edit-sell-price').value = parseFloat(item.sell_price);
        document.getElementById('edit-stock-qty').value = item.stock_qty;
        document.getElementById('edit-stock-default').value = item.stock_default_qty;
        document.getElementById('edit-auto-refresh').checked = item.auto_refresh_enabled;
        document.getElementById('edit-refresh-time').value = item.refresh_time ? item.refresh_time.substring(0, 5) : '00:00';
        document.getElementById('edit-description').value = item.description || '';
        document.getElementById('edit-photo-url').value = item.photo_url || '';

        // Set photo preview if exists
        if (item.photo_url) {
            setPhotoPreview('edit', item.photo_url);
        } else {
            removePhoto('edit');
        }

        document.getElementById('modal-edit-menu').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('modal-edit-menu').classList.add('hidden');
        removePhoto('edit');
    }
</script>
@endsection
