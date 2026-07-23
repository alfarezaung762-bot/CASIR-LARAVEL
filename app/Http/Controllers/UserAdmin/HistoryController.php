<?php

namespace App\Http\Controllers\UserAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\Employee;
use App\Models\AuditLog;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $isAdmin = Auth::guard('web')->check();
        $isEmployee = Auth::guard('employee')->check();

        if (!$isAdmin && !$isEmployee) {
            return redirect()->route('landing')->with('error', 'Silakan login terlebih dahulu.');
        }

        $startDate = $request->get('start_date', date('Y-m-d'));
        $endDate = $request->get('end_date', date('Y-m-d'));
        $cashierId = $request->get('cashier_id');
        $paymentMethod = $request->get('payment_method');

        $query = Transaction::with('items')->where('is_deleted', false);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        if ($cashierId) {
            $query->where('cashier_id', $cashierId);
        }

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();
        $totalSales = $transactions->where('status', 'completed')->sum('total_amount');
        $totalCount = $transactions->count();

        $employees = Employee::orderBy('name', 'asc')->get();

        return view('Dashboard.users.history.index', compact(
            'transactions', 'totalSales', 'totalCount', 'employees',
            'startDate', 'endDate', 'cashierId', 'paymentMethod', 'isAdmin'
        ));
    }

    public function softDelete($id)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang memiliki hak akses untuk menghapus riwayat transaksi.');
        }

        $transaction = Transaction::findOrFail($id);
        $admin = Auth::guard('web')->user();

        $transaction->update([
            'is_deleted' => true,
            'deleted_at' => now(),
            'deleted_by' => $admin->id,
        ]);

        AuditLog::create([
            'actor_type' => 'admin',
            'actor_id' => $admin->id,
            'action' => 'soft_delete_transaction',
            'target_table' => 'transactions',
            'target_id' => $transaction->id,
            'meta' => [
                'code' => $transaction->transaction_code,
                'total' => $transaction->total_amount,
            ],
        ]);

        return back()->with('success', "Transaksi '{$transaction->transaction_code}' berhasil dihapus dari riwayat (Soft Delete).");
    }
}
