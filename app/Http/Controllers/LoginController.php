<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;


class LoginController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }

        return view('Dashboard.login');
    }

    /**
     * Proses Login
     */
    public function login(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba login standar Laravel
       if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // 🔥 UPDATE LAST LOGIN
            $user = Auth::user();
            $user->last_login = date('Y-m-d H:i:s');
            $user->save();

            return $this->redirectToDashboard()
                ->with('success', 'Login berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Anda telah logout.');
    }

    /**
     * Redirect berdasarkan role
     */
    private function redirectToDashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = strtolower(trim(Auth::user()->role ?? ''));

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Tambah role lain kalau perlu
         if ($role === 'kepaladesa') {
             return redirect()->route('KepalaDesa/dashboard');
         }

        return redirect()->route('dashboard');
    }
}
 