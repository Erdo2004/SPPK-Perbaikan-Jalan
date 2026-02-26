<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PenggunaController extends Controller
{
    // Halaman utama
    public function kelolaPengguna()
    {
        $pengguna = User::all();
        return view('admin.kelolaPengguna', compact('pengguna'));
    }

    // Tambah pengguna
    public function tambahPengguna(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'telepon' => $request->telepon,
            'desa' => $request->desa,
            'status' => 'Aktif',
        ]);

        return redirect()->route('admin.kelolaPengguna')->with('success', 'Pengguna berhasil ditambahkan');
    }

    // Ambil data pengguna (untuk AJAX)
   public function getPengguna($id)
{
    $user = User::find($id);
    
    if ($user) {
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'password' => $user->password, // Hash password
                'role' => $user->role,
                'desa' => $user->desa,
                'status' => $user->status,
                'telepon' => $user->telepon,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at
            ]
        ]);
    }
    
    return response()->json(['success' => false]);
}
    // Update pengguna
    public function updatePengguna(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'telepon' => $request->telepon,
            'desa' => $request->desa,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect()->route('admin.kelolaPengguna')->with('success', 'Pengguna berhasil diperbarui');
    }

    // Hapus pengguna
    public function hapusPengguna($id)
    {
        if ($id == Auth::id()) {
            return redirect()->route('admin.kelolaPengguna')->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        User::findOrFail($id)->delete();
        return redirect()->route('admin.kelolaPengguna')->with('success', 'Pengguna berhasil dihapus');
    }
}