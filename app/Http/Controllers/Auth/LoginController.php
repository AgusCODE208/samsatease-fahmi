<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    // ===============================
    // TAMPILAN LOGIN
    // ===============================
    public function login()
    {
        // kalau sudah login, jangan balik ke login
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    // ===============================
    // PROSES LOGIN
    // ===============================
    public function postlogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // cari user
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        if ($user->status !== 'aktif') {
            return back()->with('error', 'Akun nonaktif');
        }

        // login manual
        Auth::login($user);

        return $this->redirectByRole($user);
    }

    // ===============================
    // LOGOUT
    // ===============================
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }

    // ===============================
    // REDIRECT BERDASARKAN ROLE
    // ===============================
    private function redirectByRole($user)
    {
        if ($user->role === 'master') {
            return redirect()->route('master.dashboard');
        }

        return redirect()->route('admin.dashboard');
    }

    // ===============================
    // TAMPILAN PROFILE SETTINGS
    public function profileSettings()
    {
        $user = Auth::user();

        // Stats sederhana tanpa log
        $stats = [
            'last_login' => $user->last_login_at ?? $user->created_at,
        ];

        return view('auth.profile', compact('user', 'stats'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ], [
            'current_password.required_with' => 'Password saat ini diperlukan untuk mengubah password',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok',
            'new_password.min' => 'Password minimal 8 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update profile data
        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
        ];

        // Handle password change
        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'Password saat ini salah'])
                    ->withInput();
            }

            $data['password'] = Hash::make($request->new_password);
        }

        $user->update($data);

        return redirect()->route('profile.settings')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
