<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
     public function index()
    {
        // Hitung semua laporan di database
        $totalLaporan = Laporan::count();
        
        // Hitung laporan berdasarkan status
        $diproses = Laporan::where('status', 'diproses')->count();
        $selesai = Laporan::where('status', 'selesai')->count();
        $pending = Laporan::where('status', 'pending')->count();
        $ditolak = Laporan::where('status', 'ditolak')->count();
        
        // Hitung berdasarkan jenis kerusakan
        $rusakParah = Laporan::where('jenis_kerusakan', 'rusak_parah')->count();
        $rusak = Laporan::where('jenis_kerusakan', 'rusak')->count();
        $sedang = Laporan::where('jenis_kerusakan', 'sedang')->count();
        
        // Aktivitas terbaru (10 laporan terakhir)
        $aktivitasTerbaru = Laporan::with('user')
                            ->orderBy('created_at', 'desc')
                            ->limit(10)
                            ->get();
        
        return view('info', compact(
            'totalLaporan',
            'diproses',
            'selesai',
            'pending',
            'ditolak',
            'rusakParah',
            'rusak',
            'sedang',
            'aktivitasTerbaru'
        ));
    }
    // Tampilkan form
    public function createLaporan()
    {
        return view('KepalaDesa.buatLaporan');
    }

    // Simpan laporan ke database
    public function storeLaporan(Request $request)
    {
     
        $validated = $request->validate([
            'nama_jalan' => 'required|string|max:255',
            'panjang' => 'required|numeric|min:1',
            'lhr' => 'required|integer|min:1',
            'jenis_kerusakan' => 'required|in:sedang,rusak,rusak_parah',
            'jenis_perkerasan' => 'required|in:hotmix,lapen,beton,kerikil,tanah',
            'deskripsi' => 'required|string|min:30',
            'foto' => 'nullable|image|max:5120',
            'koordinat' => 'nullable|string|max:100'
        ]);

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('laporan_foto', 'public');
        }

        // Tambahkan field otomatis
        $validated['user_id'] = Auth::id(); // user login
        $validated['status'] = 'pending';
        $validated['tanggal_laporan'] = now();

        // Simpan ke database
        Laporan::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Laporan berhasil dikirim!');
    }

    // DASHBOARD - TAMBAHKAN METHOD INI
    public function dashboard()
    {
        $user = Auth::user();
        
        // Ambil laporan milik user yang login
        $laporan = Laporan::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
        
        // Statistik untuk user
        $totalLaporan = $laporan->count();
        $pending = $laporan->where('status', 'pending')->count();
        $diproses = $laporan->where('status', 'diproses')->count();
        $selesai = $laporan->where('status', 'selesai')->count();
        $ditolak = $laporan->where('status', 'ditolak')->count();
        
        return view('KepalaDesa.dashboard', compact(
            'user', 
            'laporan', 
            'totalLaporan', 
            'pending', 
            'diproses', 
            'selesai', 
            'ditolak'
        ));
    }
    
public function laporanSaya()
{
    $user = Auth::user();
    
    // Ambil laporan BERDASARKAN ID USER YANG LOGIN
    // Hanya menampilkan laporan milik user ini sendiri
    $laporan = Laporan::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
    
    // Statistik berdasarkan user yang login
    $totalLaporan = Laporan::where('user_id', $user->id)->count();
    $pending = Laporan::where('user_id', $user->id)->where('status', 'pending')->count();
    $diproses = Laporan::where('user_id', $user->id)->where('status', 'diproses')->count();
    $selesai = Laporan::where('user_id', $user->id)->where('status', 'selesai')->count();
    $ditolak = Laporan::where('user_id', $user->id)->where('status', 'ditolak')->count();
    
    return view('KepalaDesa.laporansaya', compact(
        'laporan', 
        'totalLaporan', 
        'pending', 
        'diproses', 
        'selesai', 
        'ditolak'
    ));
}
// Method untuk menampilkan detail laporan
public function showLaporan($id)
{
    $user = Auth::user();
    
    // Ambil laporan berdasarkan ID DAN pastikan user_id = user yang login
    $laporan = Laporan::where('user_id', $user->id)
                ->where('id', $id)
                ->firstOrFail();
    
    return view('KepalaDesa.laporandetail', compact('laporan'));
}

// Method untuk menampilkan form edit laporan
public function editLaporan($id)
{
    $user = Auth::user();
    
    // Pastikan laporan milik user yang login
    $laporan = Laporan::where('user_id', $user->id)
                ->where('id', $id)
                ->firstOrFail();
    
    // Hanya boleh edit jika status pending
    if ($laporan->status != 'pending') {
        return redirect()->route('laporan.saya')
            ->with('error', 'Laporan tidak dapat diedit karena sudah diproses.');
    }
    
    return view('KepalaDesa.laporanedit', compact('laporan'));
}

public function updateLaporan(Request $request, $id)
{
    $user = Auth::user();
    
    // Pastikan laporan milik user yang login
    $laporan = Laporan::where('user_id', $user->id)
                ->where('id', $id)
                ->firstOrFail();
    
    // Validasi
    $validated = $request->validate([
        'nama_jalan' => 'required|string|max:255',
        'panjang' => 'required|numeric|min:1',
        'lhr' => 'required|integer|min:1',
        'jenis_kerusakan' => 'required|in:sedang,rusak,rusak_parah',
        'jenis_perkerasan' => 'required|in:hotmix,lapen,beton,kerikil,tanah',
        'deskripsi' => 'required|string|min:30',
        'foto' => 'nullable|image|max:5120',
        'koordinat' => 'nullable|string|max:100'
    ]);
    
    // Upload foto jika ada
    if ($request->hasFile('foto')) {
        // Hapus foto lama jika ada
        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }
        $validated['foto'] = $request->file('foto')->store('laporan_foto', 'public');
    }
    
    $laporan->update($validated);
    
    return redirect()->route('laporan.saya')
        ->with('success', 'Laporan berhasil diperbarui.');
}



// Method untuk hapus laporan
public function destroyLaporan($id)
{
    $user = Auth::user();
    
    // Pastikan laporan milik user yang login
    $laporan = Laporan::where('user_id', $user->id)
                ->where('id', $id)
                ->firstOrFail();
    
    // Hapus foto jika ada
    if ($laporan->foto) {
        Storage::disk('public')->delete($laporan->foto);
    }
    
    $laporan->delete();
    
    return redirect()->route('laporan.saya')
        ->with('success', 'Laporan berhasil dihapus.');
}
}