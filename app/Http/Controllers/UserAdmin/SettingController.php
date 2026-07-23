<?php

namespace App\Http\Controllers\UserAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use App\Models\AuditLog;
use App\Models\StockRefreshLog;

class SettingController extends Controller
{
    public function index()
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('user.pos.index')->with('error', 'Akses terbatas untuk Admin Toko.');
        }

        $retentionDays = Setting::where('key', 'history_retention_days')->value('value') ?? '30';
        $defaultRefreshTime = Setting::where('key', 'default_refresh_time')->value('value') ?? '00:00';

        $auditLogs = AuditLog::orderBy('created_at', 'desc')->take(20)->get();
        $stockLogs = StockRefreshLog::with('menuItem')->orderBy('refreshed_at', 'desc')->take(20)->get();

        return view('Dashboard.users.settings.index', compact('retentionDays', 'defaultRefreshTime', 'auditLogs', 'stockLogs'));
    }

    public function update(Request $request)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat merubah pengaturan.');
        }

        $request->validate([
            'history_retention_days' => 'required|integer|min:1|max:365',
            'default_refresh_time' => 'required|date_format:H:i',
        ]);

        $admin = Auth::guard('web')->user();

        Setting::updateOrCreate(
            ['key' => 'history_retention_days'],
            ['value' => $request->history_retention_days, 'updated_by' => $admin->id]
        );

        Setting::updateOrCreate(
            ['key' => 'default_refresh_time'],
            ['value' => $request->default_refresh_time, 'updated_by' => $admin->id]
        );

        AuditLog::create([
            'actor_type' => 'admin',
            'actor_id' => $admin->id,
            'action' => 'update_settings',
            'target_table' => 'settings',
            'meta' => [
                'retention' => $request->history_retention_days,
                'refresh_time' => $request->default_refresh_time,
            ],
        ]);

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
