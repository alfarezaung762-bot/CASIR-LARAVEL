<?php

namespace App\Http\Controllers\UserAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\StockRefreshLog;
use App\Models\AuditLog;

class MenuController extends Controller
{
    public function index()
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('user.pos.index')->with('error', 'Akses terbatas untuk Admin Toko.');
        }

        $categories = Category::withCount('menuItems')->orderBy('is_default', 'desc')->orderBy('name', 'asc')->get();
        $menuItems = MenuItem::with('category')->orderBy('created_at', 'desc')->get();

        return view('Dashboard.users.menu.index', compact('categories', 'menuItems'));
    }

    public function store(Request $request)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat menambah menu.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'photo_url' => 'nullable|url|max:500',
            'description' => 'nullable|string',
            'stock_qty' => 'required|integer|min:0',
            'stock_default_qty' => 'required|integer|min:0',
            'auto_refresh_enabled' => 'nullable|boolean',
            'refresh_time' => 'nullable|date_format:H:i',
        ]);

        $admin = Auth::guard('web')->user();

        $menuItem = MenuItem::create([
            'name' => $request->name,
            'cost_price' => $request->cost_price,
            'sell_price' => $request->sell_price,
            'category_id' => $request->category_id,
            'photo_url' => $request->photo_url,
            'description' => $request->description,
            'stock_qty' => $request->stock_qty,
            'stock_default_qty' => $request->stock_default_qty,
            'auto_refresh_enabled' => $request->has('auto_refresh_enabled'),
            'refresh_time' => $request->refresh_time ?: '00:00',
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        AuditLog::create([
            'actor_type' => 'admin',
            'actor_id' => $admin->id,
            'action' => 'create_menu',
            'target_table' => 'menu_items',
            'target_id' => $menuItem->id,
            'meta' => ['name' => $menuItem->name],
        ]);

        return back()->with('success', "Menu '{$menuItem->name}' berhasil ditambahkan.");
    }

    public function update(Request $request, $id)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat mengedit menu.');
        }

        $menuItem = MenuItem::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'photo_url' => 'nullable|url|max:500',
            'description' => 'nullable|string',
            'stock_qty' => 'required|integer|min:0',
            'stock_default_qty' => 'required|integer|min:0',
            'refresh_time' => 'nullable|date_format:H:i',
        ]);

        $admin = Auth::guard('web')->user();

        $menuItem->update([
            'name' => $request->name,
            'cost_price' => $request->cost_price,
            'sell_price' => $request->sell_price,
            'category_id' => $request->category_id,
            'photo_url' => $request->photo_url,
            'description' => $request->description,
            'stock_qty' => $request->stock_qty,
            'stock_default_qty' => $request->stock_default_qty,
            'auto_refresh_enabled' => $request->has('auto_refresh_enabled'),
            'refresh_time' => $request->refresh_time ?: '00:00',
        ]);

        AuditLog::create([
            'actor_type' => 'admin',
            'actor_id' => $admin->id,
            'action' => 'update_menu',
            'target_table' => 'menu_items',
            'target_id' => $menuItem->id,
            'meta' => ['name' => $menuItem->name],
        ]);

        return back()->with('success', "Menu '{$menuItem->name}' berhasil diperbarui.");
    }

    public function destroy($id)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat menghapus menu.');
        }

        $menuItem = MenuItem::findOrFail($id);
        $name = $menuItem->name;
        $admin = Auth::guard('web')->user();

        $menuItem->delete();

        AuditLog::create([
            'actor_type' => 'admin',
            'actor_id' => $admin->id,
            'action' => 'delete_menu',
            'target_table' => 'menu_items',
            'target_id' => $id,
            'meta' => ['name' => $name],
        ]);

        return back()->with('success', "Menu '{$name}' berhasil dihapus.");
    }

    public function toggleActive($id)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat merubah status menu.');
        }

        $menuItem = MenuItem::findOrFail($id);
        $menuItem->is_active = !$menuItem->is_active;
        $menuItem->save();

        return back()->with('success', "Status menu '{$menuItem->name}' diperbarui.");
    }

    public function manualRefreshStock($id)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat memulihkan stok.');
        }

        $menuItem = MenuItem::findOrFail($id);
        $oldQty = $menuItem->stock_qty;
        $newQty = $menuItem->stock_default_qty;

        $menuItem->stock_qty = $newQty;
        $menuItem->save();

        $admin = Auth::guard('web')->user();

        StockRefreshLog::create([
            'menu_item_id' => $menuItem->id,
            'old_qty' => $oldQty,
            'new_qty' => $newQty,
            'type' => 'manual',
            'triggered_by' => $admin->id,
            'refreshed_at' => now(),
        ]);

        return back()->with('success', "Stok '{$menuItem->name}' berhasil dipulihkan ke default ({$newQty}).");
    }

    public function storeCategory(Request $request)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat membuat kategori.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:makanan,minuman',
        ]);

        $admin = Auth::guard('web')->user();

        $category = Category::create([
            'name' => $request->name,
            'type' => $request->type,
            'is_default' => false,
            'created_by' => $admin->id,
        ]);

        return back()->with('success', "Kategori '{$category->name}' ({$category->type}) berhasil dibuat.");
    }

    public function destroyCategory($id)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat menghapus kategori.');
        }

        $category = Category::findOrFail($id);

        if ($category->is_default) {
            return back()->with('error', "Kategori default '{$category->name}' tidak dapat dihapus.");
        }

        $name = $category->name;
        $category->delete();

        return back()->with('success', "Kategori '{$name}' berhasil dihapus.");
    }
}
