<?php

namespace App\Http\Controllers\UserAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;
use App\Models\AuditLog;

class PegawaiController extends Controller
{
    public function index()
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('user.pos.index')->with('error', 'Akses terbatas untuk Admin Toko.');
        }

        $employees = Employee::with('creator')->orderBy('created_at', 'desc')->get();

        return view('Dashboard.users.pegawai.index', compact('employees'));
    }

    public function store(Request $request)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat menambah pegawai.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:kasir,pelayan',
            'login_id' => 'required|string|unique:employees,login_id|max:100|regex:/^[a-zA-Z0-9_-]+$/',
            'password' => 'required|string|min:8',
        ], [
            'login_id.regex' => 'ID Login hanya boleh berisi huruf, angka, strip, dan underscore (tanpa spasi dan karakter @).',
            'login_id.unique' => 'ID Login ini sudah digunakan oleh pegawai lain.',
            'password.min' => 'Password minimal harus 8 karakter.',
        ]);

        $admin = Auth::guard('web')->user();

        $employee = Employee::create([
            'created_by' => $admin->id,
            'name' => $request->name,
            'role' => $request->role,
            'login_id' => strtolower($request->login_id),
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        AuditLog::create([
            'actor_type' => 'admin',
            'actor_id' => $admin->id,
            'action' => 'create_employee',
            'target_table' => 'employees',
            'target_id' => $employee->id,
            'meta' => ['login_id' => $employee->login_id, 'name' => $employee->name],
        ]);

        return back()->with('success', "Akun pegawai '{$employee->name}' ({$employee->role}) berhasil dibuat.");
    }

    public function update(Request $request, $id)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat mengubah data pegawai.');
        }

        $employee = Employee::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:kasir,pelayan',
            'login_id' => 'required|string|max:100|regex:/^[a-zA-Z0-9_-]+$/|unique:employees,login_id,' . $id,
            'password' => 'nullable|string|min:8',
        ]);

        $data = [
            'name' => $request->name,
            'role' => $request->role,
            'login_id' => strtolower($request->login_id),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $employee->update($data);

        return back()->with('success', "Data pegawai '{$employee->name}' berhasil diperbarui.");
    }

    public function toggleActive($id)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat merubah status pegawai.');
        }

        $employee = Employee::findOrFail($id);
        $employee->is_active = !$employee->is_active;
        $employee->save();

        $statusText = $employee->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun pegawai '{$employee->name}' telah {$statusText}.");
    }

    public function destroy($id)
    {
        if (!Auth::guard('web')->check()) {
            return back()->with('error', 'Hanya Admin yang dapat menghapus akun pegawai.');
        }

        $employee = Employee::findOrFail($id);
        $name = $employee->name;
        $employee->delete();

        return back()->with('success', "Akun pegawai '{$name}' telah dihapus.");
    }
}
