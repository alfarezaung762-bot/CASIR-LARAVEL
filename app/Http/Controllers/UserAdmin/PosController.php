<?php

namespace App\Http\Controllers\UserAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\AuditLog;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $isAdmin = Auth::guard('web')->check();
        $isEmployee = Auth::guard('employee')->check();

        if (!$isAdmin && !$isEmployee) {
            return redirect()->route('landing')->with('error', 'Silakan login terlebih dahulu.');
        }

        $typeFilter = $request->get('type', 'all'); // makanan, minuman, or all
        $categoryFilter = $request->get('category_id');
        $search = $request->get('search');

        $categoriesQuery = Category::query();
        $categories = $categoriesQuery->orderBy('is_default', 'desc')->orderBy('name', 'asc')->get();

        $menuItemsQuery = MenuItem::with('category')->where('is_active', true);

        if ($typeFilter !== 'all') {
            $menuItemsQuery->whereHas('category', function ($q) use ($typeFilter) {
                $q->where('type', $typeFilter);
            });
        }

        if ($categoryFilter) {
            $menuItemsQuery->where('category_id', $categoryFilter);
        }

        if ($search) {
            $menuItemsQuery->where('name', 'like', "%{$search}%");
        }

        $menuItems = $menuItemsQuery->orderBy('name', 'asc')->get();

        // Security rule: hide cost_price if logged in as employee (kasir/pelayan)
        if ($isEmployee) {
            $menuItems->makeHidden(['cost_price']);
        }

        $currentUser = $isAdmin ? Auth::guard('web')->user() : Auth::guard('employee')->user();
        $currentRole = $isAdmin ? 'Admin' : ucfirst(Auth::guard('employee')->user()->role);

        return view('Dashboard.users.pos.index', compact('categories', 'menuItems', 'currentUser', 'currentRole', 'isAdmin', 'typeFilter', 'categoryFilter', 'search'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.qty' => 'required|integer|min:1',
            'payment_method' => 'required|in:tunai,gopay,qris',
            'notes' => 'nullable|string',
        ]);

        $isAdmin = Auth::guard('web')->check();
        $employee = Auth::guard('employee')->user();
        $user = Auth::guard('web')->user();

        $cashierId = $employee ? $employee->id : null;
        $cashierName = $employee ? $employee->name : ($user ? $user->name : 'Admin');
        $cashierRole = $employee ? $employee->role : 'admin';

        DB::beginTransaction();
        try {
            // Server-side stock validation & calculation
            $totalAmount = 0;
            $itemsToProcess = [];

            foreach ($request->items as $itemData) {
                $menuItem = MenuItem::where('id', $itemData['id'])->lockForUpdate()->first();

                if (!$menuItem || !$menuItem->is_active) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Produk '{$menuItem->name}' sedang tidak aktif."
                    ], 422);
                }

                if ($menuItem->stock_qty < $itemData['qty']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Stok produk '{$menuItem->name}' tidak mencukupi (Sisa stok: {$menuItem->stock_qty})."
                    ], 422);
                }

                $subtotal = $menuItem->sell_price * $itemData['qty'];
                $totalAmount += $subtotal;

                $itemsToProcess[] = [
                    'menu_item' => $menuItem,
                    'qty' => $itemData['qty'],
                    'subtotal' => $subtotal,
                ];
            }

            // Create Invoice Code
            $datePrefix = date('Ymd');
            $countToday = Transaction::whereDate('created_at', date('Y-m-d'))->count() + 1;
            $transactionCode = 'INV-' . $datePrefix . '-' . str_pad($countToday, 4, '0', STR_PAD_LEFT);

            $transaction = Transaction::create([
                'transaction_code' => $transactionCode,
                'cashier_id' => $cashierId,
                'cashier_name_snap' => $cashierName,
                'cashier_role_snap' => $cashierRole,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => 'paid',
                'status' => 'completed',
                'notes' => $request->notes,
                'is_deleted' => false,
            ]);

            foreach ($itemsToProcess as $processed) {
                $item = $processed['menu_item'];
                $qty = $processed['qty'];

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'menu_item_id' => $item->id,
                    'item_name_snap' => $item->name,
                    'sell_price_snap' => $item->sell_price,
                    'cost_price_snap' => $item->cost_price,
                    'qty' => $qty,
                    'subtotal' => $processed['subtotal'],
                ]);

                // Decrement live stock
                $item->decrement('stock_qty', $qty);
            }

            AuditLog::create([
                'actor_type' => $cashierRole,
                'actor_id' => $cashierId ?? ($user ? $user->id : 0),
                'action' => 'checkout_transaction',
                'target_table' => 'transactions',
                'target_id' => $transaction->id,
                'meta' => [
                    'code' => $transactionCode,
                    'total' => $totalAmount,
                    'payment_method' => $request->payment_method,
                ],
            ]);

            DB::commit();

            $transaction->load('items');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses!',
                'transaction' => $transaction
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}
