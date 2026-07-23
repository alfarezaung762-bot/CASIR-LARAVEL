<?php

namespace App\Http\Controllers\UserAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\Employee;
use App\Models\AuditLog;

class AuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if (!$user) {
                $user = User::create([
                    'google_id' => $googleUser->getId(),
                    'name' => $googleUser->getName() ?? 'Admin Toko',
                    'email' => $googleUser->getEmail(),
                    'avatar_url' => $googleUser->getAvatar(),
                    'role' => 'admin',
                    'is_active' => true,
                ]);
            } else {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'name' => $googleUser->getName() ?? $user->name,
                    'avatar_url' => $googleUser->getAvatar() ?? $user->avatar_url,
                ]);
            }

            if (!$user->is_active) {
                return redirect()->route('landing')->with('error', 'Akun admin Anda telah dinonaktifkan.');
            }

            Auth::guard('web')->login($user);

            AuditLog::create([
                'actor_type' => 'admin',
                'actor_id' => $user->id,
                'action' => 'login_google',
                'target_table' => 'users',
                'target_id' => $user->id,
                'meta' => ['email' => $user->email],
            ]);

            return redirect()->route('user.pos.index')->with('success', 'Selamat datang, ' . $user->name);
        } catch (\Exception $e) {
            return redirect()->route('landing')->with('error', 'Gagal login via Google: ' . $e->getMessage());
        }
    }

    public function loginEmployee(Request $request)
    {
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $employee = Employee::where('login_id', $request->login_id)->first();

        if (!$employee || !$employee->is_active) {
            return back()->with('error', 'ID Login tidak ditemukan atau akun dinonaktifkan.');
        }

        if (Auth::guard('employee')->attempt(['login_id' => $request->login_id, 'password' => $request->password])) {
            $employee->update(['last_login_at' => now()]);

            AuditLog::create([
                'actor_type' => $employee->role,
                'actor_id' => $employee->id,
                'action' => 'login_employee',
                'target_table' => 'employees',
                'target_id' => $employee->id,
                'meta' => ['login_id' => $employee->login_id],
            ]);

            return redirect()->route('user.pos.index')->with('success', 'Selamat bekerja, ' . $employee->name);
        }

        return back()->with('error', 'Password yang Anda masukkan salah.');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        if (Auth::guard('employee')->check()) {
            Auth::guard('employee')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah berhasil keluar.');
    }
}
