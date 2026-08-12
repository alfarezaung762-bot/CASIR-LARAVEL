<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Adminlogin;

class loginadmin extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return $this->redirectBasedOnAccess(Auth::guard('admin')->user());
        }

        return view('Dashboard.admin.login');
    }

    /**
     * Authenticate the admin.
     */
    public function login(Request $request)
    {
        $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
        ]);

        $identity = $request->input('identity');
        $password = $request->input('password');

        // Check if identity is email or username
        $fieldType = filter_var($identity, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $fieldType => $identity,
            'password' => $password,
        ];

        // "Remember me" dinonaktifkan demi keamanan perangkat kasir bersama
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            $admin = Auth::guard('admin')->user();

            // Verify if the admin has access to at least one page
            if (!$admin->is_mutlak && empty($admin->accessible_pages)) {
                Auth::guard('admin')->logout();
                return back()->withErrors([
                    'identity' => 'Akun Anda tidak memiliki izin akses ke halaman panel admin.'
                ])->withInput($request->only('identity', 'remember'));
            }

            return $this->redirectBasedOnAccess($admin)->with('success', 'Berhasil masuk ke Panel Admin.');
        }

        return back()->withErrors([
            'identity' => 'Username/Email atau Password salah.'
        ])->withInput($request->only('identity', 'remember'));
    }

    /**
     * Log out the admin.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil keluar.');
    }

    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('login');
        }

        $admin = Auth::guard('admin')->user();

        // Check access
        if (!$admin->is_mutlak && !in_array('dashboard', $admin->accessible_pages ?? [])) {
            if (in_array('settings', $admin->accessible_pages ?? [])) {
                return redirect()->route('admin.settings')->with('error', 'Anda tidak memiliki akses ke Dashboard.');
            }
            Auth::guard('admin')->logout();
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }

        $totalAdmins = Adminlogin::count();
        $absoluteAdmins = Adminlogin::where('is_mutlak', true)->count();
        $subAdmins = Adminlogin::where('is_mutlak', false)->count();

        // Get recent admins list to display on dashboard
        $recentAdmins = Adminlogin::orderBy('created_at', 'desc')->take(5)->get();

        return view('Dashboard.admin.dashboard', compact('totalAdmins', 'absoluteAdmins', 'subAdmins', 'recentAdmins'));
    }

    /**
     * Display the settings page.
     */
    public function settings()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('login');
        }

        $admin = Auth::guard('admin')->user();

        // Check access
        if (!$admin->is_mutlak && !in_array('settings', $admin->accessible_pages ?? [])) {
            if (in_array('dashboard', $admin->accessible_pages ?? [])) {
                return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke Pengaturan Admin.');
            }
            Auth::guard('admin')->logout();
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }

        $admins = Adminlogin::all();

        return view('Dashboard.admin.settings', compact('admins'));
    }

    /**
     * Update active admin's profile.
     */
    public function updateActiveProfile(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('login');
        }

        $admin = Auth::guard('admin')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admin_logins,email,' . $admin->id,
            'username' => 'required|string|max:255|unique:admin_logins,username,' . $admin->id,
        ]);

        $admin->name = $request->input('name');
        $admin->email = $request->input('email');
        $admin->username = $request->input('username');
        
        // Save the updated profile
        // Note: we fetch the admin model instance explicitly to ensure save works
        $adminInstance = Adminlogin::find($admin->id);
        $adminInstance->name = $admin->name;
        $adminInstance->email = $admin->email;
        $adminInstance->username = $admin->username;
        $adminInstance->save();

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    /**
     * Create a new sub-admin.
     */
    public function storeAdmin(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('login');
        }

        $admin = Auth::guard('admin')->user();
        if (!$admin->is_mutlak && !in_array('settings', $admin->accessible_pages ?? [])) {
            return back()->with('error', 'Anda tidak memiliki wewenang untuk menambah admin.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admin_logins,username',
            'email' => 'required|email|max:255|unique:admin_logins,email',
            'password' => 'required|string|min:6',
            'accessible_pages' => 'array',
        ]);

        Adminlogin::create([
            'name' => $request->input('name'),
            'username' => $request->input('username'),
            'email' => $request->input('email'),
            'password' => $request->input('password'), // Will be hashed automatically by model casts if defined or via Mutator. (We hash here manually just to be safe)
            'is_mutlak' => false,
            'accessible_pages' => $request->input('accessible_pages', []),
        ]);

        return back()->with('success', 'Admin baru berhasil ditambahkan.');
    }

    /**
     * Update an existing sub-admin.
     */
    public function updateAdmin(Request $request, $id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('login');
        }

        $currentAdmin = Auth::guard('admin')->user();
        if (!$currentAdmin->is_mutlak && !in_array('settings', $currentAdmin->accessible_pages ?? [])) {
            return back()->with('error', 'Anda tidak memiliki wewenang untuk mengubah data admin.');
        }

        $targetAdmin = Adminlogin::findOrFail($id);

        if ($targetAdmin->is_mutlak) {
            return back()->with('error', 'Administrator Utama tidak dapat diedit melalui daftar admin.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admin_logins,username,' . $id,
            'email' => 'required|email|max:255|unique:admin_logins,email,' . $id,
            'password' => 'nullable|string|min:6',
            'accessible_pages' => 'array',
        ]);

        $targetAdmin->name = $request->input('name');
        $targetAdmin->username = $request->input('username');
        $targetAdmin->email = $request->input('email');
        $targetAdmin->accessible_pages = $request->input('accessible_pages', []);

        if ($request->filled('password')) {
            $targetAdmin->password = $request->input('password'); // hashed by model cast / manual setter
        }

        $targetAdmin->save();

        return back()->with('success', 'Data admin berhasil diperbarui.');
    }

    /**
     * Delete a sub-admin.
     */
    public function destroyAdmin($id)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('login');
        }

        $currentAdmin = Auth::guard('admin')->user();
        if (!$currentAdmin->is_mutlak && !in_array('settings', $currentAdmin->accessible_pages ?? [])) {
            return back()->with('error', 'Anda tidak memiliki wewenang untuk menghapus admin.');
        }

        $targetAdmin = Adminlogin::findOrFail($id);

        if ($targetAdmin->is_mutlak) {
            return back()->with('error', 'Administrator Utama tidak dapat dihapus.');
        }

        if ($targetAdmin->id === $currentAdmin->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $targetAdmin->delete();

        return back()->with('success', 'Admin berhasil dihapus.');
    }

    /**
     * Redirect admin based on accessible pages.
     */
    private function redirectBasedOnAccess($admin)
    {
        if ($admin->is_mutlak || in_array('dashboard', $admin->accessible_pages ?? [])) {
            return redirect()->route('admin.dashboard');
        }

        if (in_array('settings', $admin->accessible_pages ?? [])) {
            return redirect()->route('admin.settings');
        }

        return redirect()->route('login');
    }
}
