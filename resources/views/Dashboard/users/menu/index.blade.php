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
        max-width: 180px;
        border: 2px dashed #CBD5E1;
        border-radius: 0.75rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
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
        background: rgba(15,23,42,0.5);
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
        height: 3px;
        background: #E2E8F0;
        border-radius: 2px;
        overflow: hidden;
        width: 100%;
    }
    .upload-progress-bar .bar {
        height: 100%;
        background: #6366F1;
        border-radius: 2px;
        transition: width 0.3s ease;
    }

    /* Cropper Modal */
    .cropper-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 60;
        background: rgba(15,23,42,0.7);
        backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .cropper-container-inner {
        background: white;
        border-radius: 1rem;
        padding: 1.25rem;
        max-width: 480px;
        width: 100%;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    .cropper-container-inner img {
        max-width: 100%;
        display: block;
    }
</style>
@endpush

@section('content')
<div class="space-y-5">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-5 rounded-xl border border-slate-200/80">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Menu & Kategori</h2>
            <p class="text-[13px] text-slate-500 mt-0.5">Kelola produk, harga, stok, dan auto refresh harian.</p>
        </div>
        <div class="flex gap-2">
            <button onclick="document.getElementById('modal-add-category').classList.remove('hidden')" class="bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium px-3.5 py-2 rounded-lg text-xs transition-colors">
                + Kategori
            </button>
            <button onclick="document.getElementById('modal-add-menu').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg text-xs transition-colors shadow-sm">
                + Tambah Menu
            </button>
        </div>
    </div>

    <!-- Category Summary -->
    <div class="bg-white p-5 rounded-xl border border-slate-200/80 space-y-3">
        <h3 class="text-sm font-semibold text-slate-700">Kategori Terdaftar</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
            @foreach($categories as $cat)
                <div class="p-3 rounded-lg border flex items-center justify-between {{ $cat->is_default ? 'bg-indigo-50/50 border-indigo-200' : 'bg-slate-50 border-slate-200' }}">
                    <div>
                        <span class="block font-semibold text-slate-700 text-xs">{{ $cat->name }}</span>
                        <span class="text-[10px] font-medium uppercase tracking-wider {{ $cat->type === 'makanan' ? 'text-amber-600' : 'text-emerald-600' }}">
                            {{ $cat->type }} ({{ $cat->menu_items_count }} Menu)
                        </span>
                    </div>
                    @if($cat->is_default)
                        <span class="text-[10px] bg-indigo-600 text-white font-medium px-1.5 py-0.5 rounded">Induk</span>
                    @else
                        <form action="{{ route('user.menu.category.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-rose-500 transition-colors p-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Menu Items Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-slate-700">Daftar Produk ({{ $menuItems->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px] text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-100 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Harga Modal</th>
                        <th class="px-4 py-3">Harga Jual</th>
                        <th class="px-4 py-3">Stok / Default</th>
                        <th class="px-4 py-3">Auto Refresh</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($menuItems as $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 py-3 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center overflow-hidden border border-slate-200 shrink-0">
                                    @if($item->photo_url)
                                        <img src="{{ $item->photo_url }}" class="w-full h-full object-cover" alt="{{ $item->name }}">
                                    @else
                                        <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <span class="block font-semibold text-slate-800 text-sm truncate">{{ $item->name }}</span>
                                    <span class="text-[11px] text-slate-400 truncate block max-w-[180px]">{{ $item->description ?: 'Tidak ada deskripsi' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-600">
                                    {{ $item->category->name }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-500 font-mono text-xs">
                                Rp {{ number_format($item->cost_price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-slate-800 font-mono font-semibold text-xs">
                                Rp {{ number_format($item->sell_price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-semibold {{ $item->stock_qty > 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $item->stock_qty }}</span>
                                <span class="text-slate-400 font-normal"> / {{ $item->stock_default_qty }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @if($item->auto_refresh_enabled)
                                    <span class="text-[10px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
                                        ON ({{ $item->refresh_time ? substr($item->refresh_time, 0, 5) : '00:00' }})
                                    </span>
                                @else
                                    <span class="text-[10px] font-medium text-slate-400 bg-slate-100 px-2 py-0.5 rounded">
                                        OFF
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('user.menu.toggle', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-medium {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button onclick="openEditModal({{ json_encode($item) }})" class="px-2 py-1 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-md font-medium text-xs transition-colors" title="Edit Menu">
                                        Edit
                                    </button>
                                    <form action="{{ route('user.menu.refresh', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" title="Pulihkan Stok ke Default" class="px-2 py-1 bg-amber-50 text-amber-600 hover:bg-amber-100 rounded-md font-medium text-xs transition-colors">
                                            Reset
                                        </button>
                                    </form>
                                    <form action="{{ route('user.menu.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-slate-400 hover:text-rose-500 transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-slate-400 text-sm">
                                Belum ada menu ditambahkan. Klik tombol "+ Tambah Menu" di atas.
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
<div id="modal-add-menu" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl max-h-[92vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-white z-10 px-6 pt-5 pb-4 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Tambah Menu Baru</h3>
                <p class="text-[12px] text-slate-400 mt-0.5">Isi detail produk yang akan dijual</p>
            </div>
            <button onclick="closeAddModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('user.menu.store') }}" method="POST" id="form-add-menu" class="px-6 py-5 space-y-6">
            @csrf

            <!-- Section: Foto & Nama -->
            <div class="flex gap-5">
                <!-- Photo Upload -->
                <div class="shrink-0">
                    <div class="photo-upload-zone" id="add-photo-zone" onclick="document.getElementById('add-photo-input').click()" style="width:120px; max-width:120px; aspect-ratio:1/1;">
                        <div id="add-photo-placeholder" class="text-center p-2">
                            <svg class="w-7 h-7 text-slate-300 mx-auto mb-1" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/>
                            </svg>
                            <span class="text-[10px] text-slate-400 font-medium block">Upload Foto</span>
                            <span class="text-[9px] text-slate-300 block">Maks 2MB</span>
                        </div>
                        <img id="add-photo-preview" class="hidden" alt="Preview">
                        <div class="overlay-actions" id="add-photo-overlay" style="display:none">
                            <button type="button" onclick="event.stopPropagation(); document.getElementById('add-photo-input').click()" class="px-2 py-1 bg-white/90 text-slate-700 rounded text-[10px] font-medium">Ganti</button>
                            <button type="button" onclick="event.stopPropagation(); removePhoto('add')" class="px-2 py-1 bg-rose-500 text-white rounded text-[10px] font-medium">Hapus</button>
                        </div>
                    </div>
                    <input type="file" id="add-photo-input" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="handlePhotoSelect(event, 'add')">
                    <input type="hidden" name="photo_url" id="add-photo-url">
                    <div id="add-upload-status" class="mt-1.5 hidden" style="width:120px;">
                        <div class="upload-progress-bar"><div class="bar" id="add-progress-bar" style="width:0%"></div></div>
                        <span class="text-[10px] text-indigo-600 font-medium mt-0.5 block" id="add-upload-text">Mengupload...</span>
                    </div>
                </div>

                <!-- Nama & Kategori -->
                <div class="flex-1 space-y-3">
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Nama Produk <span class="text-rose-400">*</span></label>
                        <input type="text" name="name" required placeholder="Contoh: Kopi Susu Gula Aren" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 placeholder-slate-300 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                    </div>
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Kategori <span class="text-rose-400">*</span></label>
                        <select name="category_id" required class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }} ({{ strtoupper($cat->type) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Deskripsi <span class="text-slate-300 font-normal">opsional</span></label>
                        <textarea name="description" rows="2" placeholder="Rasa, komposisi, catatan khusus..." class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 placeholder-slate-300 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all resize-none"></textarea>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-slate-100"></div>

            <!-- Section: Harga -->
            <div>
                <h4 class="text-[12px] font-semibold text-slate-500 uppercase tracking-wider mb-3">Harga</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Harga Modal <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[12px] text-slate-400 font-medium">Rp</span>
                            <input type="number" name="cost_price" required min="0" value="10000" class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-slate-200 rounded-lg font-mono text-[13px] text-slate-800 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1 block">Harga beli / produksi</span>
                    </div>
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-indigo-600">Harga Jual <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[12px] text-indigo-400 font-medium">Rp</span>
                            <input type="number" name="sell_price" required min="0" value="18000" class="w-full pl-10 pr-3.5 py-2.5 bg-indigo-50/50 border border-indigo-200 rounded-lg font-mono text-[13px] text-indigo-900 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1 block">Harga yang tertera di POS</span>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-slate-100"></div>

            <!-- Section: Stok -->
            <div>
                <h4 class="text-[12px] font-semibold text-slate-500 uppercase tracking-wider mb-3">Stok</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Stok Saat Ini <span class="text-rose-400">*</span></label>
                        <input type="number" name="stock_qty" required min="0" value="50" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                        <span class="text-[10px] text-slate-400 mt-1 block">Jumlah tersedia sekarang</span>
                    </div>
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Stok Default <span class="text-rose-400">*</span></label>
                        <input type="number" name="stock_default_qty" required min="0" value="50" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                        <span class="text-[10px] text-slate-400 mt-1 block">Jumlah saat di-refresh</span>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-slate-100"></div>

            <!-- Section: Auto Refresh (at bottom) -->
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200/80">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="auto_refresh_enabled" value="1" class="sr-only peer" id="add-toggle-refresh">
                                <div class="w-9 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                        </div>
                        <div>
                            <span class="text-[13px] font-semibold text-slate-700 block">Auto Refresh Stok</span>
                            <span class="text-[11px] text-slate-400 leading-relaxed block mt-0.5">Stok otomatis kembali ke jumlah default setiap hari pada jam yang ditentukan.</span>
                        </div>
                    </div>
                    <div class="shrink-0">
                        <label class="text-[10px] font-medium text-slate-400 uppercase tracking-wider block mb-1">Jam Reset</label>
                        <input type="time" name="refresh_time" value="00:00" class="px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-indigo-400 transition-all">
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" onclick="closeAddModal()" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-medium text-[13px] hover:bg-slate-200 transition-colors">Batal</button>
                <button type="submit" id="btn-add-submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-[13px] transition-colors shadow-sm">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>

<!-- ================================================================ -->
<!-- MODAL: Edit Menu -->
<!-- ================================================================ -->
<div id="modal-edit-menu" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl max-h-[92vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-white z-10 px-6 pt-5 pb-4 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Edit Menu</h3>
                <p class="text-[12px] text-slate-400 mt-0.5">Perbarui detail produk</p>
            </div>
            <button onclick="closeEditModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-edit-menu" method="POST" class="px-6 py-5 space-y-6">
            @csrf
            @method('PUT')

            <!-- Section: Foto & Nama -->
            <div class="flex gap-5">
                <!-- Photo Upload -->
                <div class="shrink-0">
                    <div class="photo-upload-zone" id="edit-photo-zone" onclick="document.getElementById('edit-photo-input').click()" style="width:120px; max-width:120px; aspect-ratio:1/1;">
                        <div id="edit-photo-placeholder" class="text-center p-2">
                            <svg class="w-7 h-7 text-slate-300 mx-auto mb-1" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/>
                            </svg>
                            <span class="text-[10px] text-slate-400 font-medium block">Upload Foto</span>
                            <span class="text-[9px] text-slate-300 block">Maks 2MB</span>
                        </div>
                        <img id="edit-photo-preview" class="hidden" alt="Preview">
                        <div class="overlay-actions" id="edit-photo-overlay" style="display:none">
                            <button type="button" onclick="event.stopPropagation(); document.getElementById('edit-photo-input').click()" class="px-2 py-1 bg-white/90 text-slate-700 rounded text-[10px] font-medium">Ganti</button>
                            <button type="button" onclick="event.stopPropagation(); removePhoto('edit')" class="px-2 py-1 bg-rose-500 text-white rounded text-[10px] font-medium">Hapus</button>
                        </div>
                    </div>
                    <input type="file" id="edit-photo-input" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="handlePhotoSelect(event, 'edit')">
                    <input type="hidden" name="photo_url" id="edit-photo-url">
                    <div id="edit-upload-status" class="mt-1.5 hidden" style="width:120px;">
                        <div class="upload-progress-bar"><div class="bar" id="edit-progress-bar" style="width:0%"></div></div>
                        <span class="text-[10px] text-indigo-600 font-medium mt-0.5 block" id="edit-upload-text">Mengupload...</span>
                    </div>
                </div>

                <!-- Nama & Kategori -->
                <div class="flex-1 space-y-3">
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Nama Produk <span class="text-rose-400">*</span></label>
                        <input type="text" name="name" id="edit-name" required placeholder="Contoh: Kopi Susu Gula Aren" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 placeholder-slate-300 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                    </div>
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Kategori <span class="text-rose-400">*</span></label>
                        <select name="category_id" id="edit-category" required class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }} ({{ strtoupper($cat->type) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Deskripsi <span class="text-slate-300 font-normal">opsional</span></label>
                        <textarea name="description" id="edit-description" rows="2" placeholder="Rasa, komposisi, catatan khusus..." class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 placeholder-slate-300 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all resize-none"></textarea>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-slate-100"></div>

            <!-- Section: Harga -->
            <div>
                <h4 class="text-[12px] font-semibold text-slate-500 uppercase tracking-wider mb-3">Harga</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Harga Modal <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[12px] text-slate-400 font-medium">Rp</span>
                            <input type="number" name="cost_price" id="edit-cost-price" required min="0" class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-slate-200 rounded-lg font-mono text-[13px] text-slate-800 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1 block">Harga beli / produksi</span>
                    </div>
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-indigo-600">Harga Jual <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[12px] text-indigo-400 font-medium">Rp</span>
                            <input type="number" name="sell_price" id="edit-sell-price" required min="0" class="w-full pl-10 pr-3.5 py-2.5 bg-indigo-50/50 border border-indigo-200 rounded-lg font-mono text-[13px] text-indigo-900 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1 block">Harga yang tertera di POS</span>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-slate-100"></div>

            <!-- Section: Stok -->
            <div>
                <h4 class="text-[12px] font-semibold text-slate-500 uppercase tracking-wider mb-3">Stok</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Stok Saat Ini <span class="text-rose-400">*</span></label>
                        <input type="number" name="stock_qty" id="edit-stock-qty" required min="0" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                        <span class="text-[10px] text-slate-400 mt-1 block">Jumlah tersedia sekarang</span>
                    </div>
                    <div>
                        <label class="block mb-1 text-[12px] font-medium text-slate-600">Stok Default <span class="text-rose-400">*</span></label>
                        <input type="number" name="stock_default_qty" id="edit-stock-default" required min="0" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/10 transition-all">
                        <span class="text-[10px] text-slate-400 mt-1 block">Jumlah saat di-refresh</span>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-slate-100"></div>

            <!-- Section: Auto Refresh (at bottom) -->
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200/80">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="auto_refresh_enabled" id="edit-auto-refresh" value="1" class="sr-only peer">
                                <div class="w-9 h-5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                        </div>
                        <div>
                            <span class="text-[13px] font-semibold text-slate-700 block">Auto Refresh Stok</span>
                            <span class="text-[11px] text-slate-400 leading-relaxed block mt-0.5">Stok otomatis kembali ke jumlah default setiap hari pada jam yang ditentukan.</span>
                        </div>
                    </div>
                    <div class="shrink-0">
                        <label class="text-[10px] font-medium text-slate-400 uppercase tracking-wider block mb-1">Jam Reset</label>
                        <input type="time" name="refresh_time" id="edit-refresh-time" value="00:00" class="px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-indigo-400 transition-all">
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-medium text-[13px] hover:bg-slate-200 transition-colors">Batal</button>
                <button type="submit" id="btn-edit-submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-[13px] transition-colors shadow-sm">Simpan Perubahan</button>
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
            <div class="flex justify-between items-center mb-3">
                <h4 class="text-sm font-semibold text-slate-800">Crop Foto (1:1)</h4>
                <button onclick="cancelCrop()" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div style="max-height: 380px; overflow: hidden;">
                <img id="cropper-image" src="" alt="Crop" style="max-width:100%">
            </div>
            <div class="flex justify-between items-center mt-3">
                <div class="flex gap-1.5">
                    <button type="button" onclick="cropperInstance.rotate(-90)" class="px-3 py-1.5 bg-slate-100 text-slate-600 rounded-md text-xs font-medium hover:bg-slate-200 transition-colors">Putar</button>
                    <button type="button" onclick="cropperInstance.reset()" class="px-3 py-1.5 bg-slate-100 text-slate-600 rounded-md text-xs font-medium hover:bg-slate-200 transition-colors">Reset</button>
                </div>
                <div class="flex gap-1.5">
                    <button type="button" onclick="cancelCrop()" class="px-3 py-1.5 bg-slate-100 text-slate-600 rounded-md text-xs font-medium hover:bg-slate-200 transition-colors">Batal</button>
                    <button type="button" onclick="applyCrop()" class="px-3 py-1.5 bg-indigo-600 text-white rounded-md text-xs font-semibold hover:bg-indigo-700 transition-colors shadow-sm">Terapkan & Upload</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Category -->
<div id="modal-add-category" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white w-full max-w-md rounded-xl p-5 shadow-2xl space-y-4">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="text-base font-bold text-slate-800">Kategori Produk Baru</h3>
            <button onclick="document.getElementById('modal-add-category').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('user.menu.category.store') }}" method="POST" class="space-y-3 text-xs text-slate-700">
            @csrf
            <div>
                <label class="block mb-1 font-medium">Nama Kategori *</label>
                <input type="text" name="name" required placeholder="Misal: Kopi, Snack, Dessert" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[13px]">
            </div>

            <div>
                <label class="block mb-1 font-medium">Tipe Induk *</label>
                <select name="type" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[13px]">
                    <option value="makanan">Makanan</option>
                    <option value="minuman">Minuman</option>
                </select>
                <span class="text-[10px] text-slate-400 mt-1 block">Setiap kategori wajib bermuara pada induk Makanan atau Minuman.</span>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-add-category').classList.add('hidden')" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg font-medium text-xs hover:bg-slate-200 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-xs transition-colors shadow-sm">Buat Kategori</button>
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
        uploadText.className = 'text-[10px] text-indigo-600 font-medium mt-1 block';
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
                uploadText.textContent = 'Upload berhasil';
                uploadText.className = 'text-[10px] text-emerald-600 font-medium mt-1 block';
                document.getElementById(target + '-photo-url').value = data.url;

                // Hide progress after a short delay
                setTimeout(() => {
                    statusEl.classList.add('hidden');
                }, 2000);
            } else {
                progressBar.style.width = '0%';
                uploadText.textContent = 'Gagal: ' + data.message;
                uploadText.className = 'text-[10px] text-rose-600 font-medium mt-1 block';
            }
        })
        .catch(err => {
            clearInterval(progressInterval);
            progressBar.style.width = '0%';
            uploadText.textContent = 'Error koneksi. Coba lagi.';
            uploadText.className = 'text-[10px] text-rose-600 font-medium mt-1 block';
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
