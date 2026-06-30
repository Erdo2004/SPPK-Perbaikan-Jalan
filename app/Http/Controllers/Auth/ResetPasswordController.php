<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ResetPasswordController extends Controller
{
    // Tampilkan form reset password
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    // Proses reset password
  public function reset(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->password = Hash::make($password);
            $user->save();

            // AUTO LOGIN
           Auth::login($user);

// 🔥 UPDATE LAST LOGIN
            $user->last_login = now();
            $user->save();
        }
    );

    // ✅ CEK STATUS DULU
    if ($status == Password::PASSWORD_RESET) {

        // ✅ CEK ROLE
        if (Auth::user()->role === 'admin') {
            return redirect('/admin/dashboard')->with('success', 'Login sebagai Admin');
        } else {
            return redirect('/dashboard')->with('success', 'Login sebagai User');
        }

    }

    // ❌ kalau gagal
    return back()->withErrors(['email' => 'Gagal reset password']);
}}