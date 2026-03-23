<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class kelolaLaporanController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function kelolaLaporan(Request $request)
    {
        $query = Laporan::with('user');
        
        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                  ->orWhere('nama_jalan', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('desa', 'LIKE', "%{$search}%")
                                ->orWhere('name', 'LIKE', "%{$search}%");
                  });
            });
        }
        
        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan jenis kerusakan
        if ($request->filled('jenis_kerusakan')) {
            $query->where('jenis_kerusakan', $request->jenis_kerusakan);
        }
        // Filter berdasarkan bulan (dari grafik)
        if ($request->filled('bulan')) {
            $bulan = $request->bulan; // format: YYYY-MM
            $query->whereYear('created_at', substr($bulan, 0, 4))
                ->whereMonth('created_at', substr($bulan, 5, 2));
        }
        // Sorting
        $query->orderBy('created_at', 'desc');
        
      $laporan = $query->orderBy('created_at', 'desc')->paginate(10);
    $laporan->appends(request()->except('page'));
        
        return view('admin.kelolaLaporan', compact('laporan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('role', 'kepala_desa')->get();
        return view('laporan.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_jalan' => 'required|string|max:255',
            'panjang' => 'required|numeric|min:0',
            'lhr' => 'required|integer|min:0',
            'jenis_kerusakan' => 'required|in:sedang,rusak,rusak_parah',
            'jenis_perkerasan' => 'required|string',
            'deskripsi' => 'required|string|min:10',
            'user_id' => 'required|exists:users,id',
            'koordinat' => 'nullable|string',
            'foto' => 'nullable|image|max:2048'
        ]);

        $data = $request->except('foto');
        $data['status'] = 'pending';
        $data['tanggal_laporan'] = now();

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/laporan'), $filename);
            $data['foto'] = 'uploads/laporan/' . $filename;
        }

        Laporan::create($data);

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
  public function show($id)
{
    try {
        
        $laporan = Laporan::with('user')->findOrFail($id);
        $laporan->foto_url = $laporan->foto ? asset('storage/' . $laporan->foto) : null;
        return response()->json($laporan);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Data tidak ditemukan'], 404);
    }
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $laporan = Laporan::findOrFail($id);
        $users = User::where('role', 'kepala_desa')->get();
        return view('laporan.edit', compact('laporan', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    try {
        $laporan = Laporan::findOrFail($id);
        
       $request->validate([
    'nama_jalan' => 'required|string|max:255',
    'panjang' => 'required|numeric|min:0',
    'lhr' => 'required|integer|min:0',
    'jenis_kerusakan' => 'required|in:sedang,rusak,rusak_parah',
    'jenis_perkerasan' => 'required|string',
    'status' => 'required|in:pending,diproses,selesai,ditolak', // Sesuaikan di sini
    'catatan_admin' => 'nullable|string',
    'koordinat' => 'nullable|string'
]);

        // Ambil data yang akan diupdate
        $data = [
            'nama_jalan' => $request->nama_jalan,
            'panjang' => $request->panjang,
            'lhr' => $request->lhr,
            'jenis_kerusakan' => $request->jenis_kerusakan,
            'jenis_perkerasan' => $request->jenis_perkerasan,
            'status' => $request->status, // Ini akan otomatis jadi string
            'catatan_admin' => $request->catatan_admin,
            'koordinat' => $request->koordinat,
        ];

        // Update data
        $laporan->update($data);

        return redirect()->route('admin.kelolaLaporan')
            ->with('success', 'Laporan berhasil diperbarui.');
            
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Gagal memperbarui laporan: ' . $e->getMessage())
            ->withInput();
    }
}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
{
    try {
        $laporan = Laporan::findOrFail($id);

        // Hapus foto jika ada
        if ($laporan->foto && file_exists(public_path($laporan->foto))) {
            unlink(public_path($laporan->foto));
        }

        $laporan->delete();

        // Redirect ke halaman kelola laporan (bukan laporan.index)
        return redirect()->route('admin.kelolaLaporan')
            ->with('success', 'Laporan berhasil dihapus.');
            
    } catch (\Exception $e) {
        return redirect()->route('admin.kelolaLaporan')
            ->with('error', 'Gagal menghapus laporan: ' . $e->getMessage());
    }
}
public function export(Request $request)
{
    try {
        // Ambil parameter search dari URL
        $search = $request->query('search');
        
        // Query laporan dengan relasi user
        $query = Laporan::with('user');
        
        // Filter berdasarkan search jika ada
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('nama_jalan', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('desa', 'LIKE', "%{$search}%")
                                ->orWhere('name', 'LIKE', "%{$search}%");
                  });
            });
        }
        
        // Ambil data
        $laporan = $query->orderBy('created_at', 'desc')->get();
        
        // Nama file (tambahkan kata kunci search jika ada)
        $filename = 'laporan';
        if (!empty($search)) {
            $filename .= '_filter_' . str_replace(' ', '_', $search);
        }
        $filename .= '_' . date('Y-m-d') . '.csv';
        
        // Headers
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        // Kolom CSV
        $columns = [
            'ID', 'Nama Jalan', 'Desa', 'Pelapor', 'Email Pelapor',
            'Panjang (m)', 'LHR', 'Jenis Kerusakan', 'Jenis Perkerasan',
            'Status', 'Tanggal Laporan'
        ];
        
        // Callback untuk stream
        $callback = function() use ($laporan, $columns) {
            $file = fopen('php://output', 'w');
            
            // BOM untuk UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Tulis header
            fputcsv($file, $columns);
            
            // Tulis data
            foreach ($laporan as $l) {
                fputcsv($file, [
                    $l->id,
                    $l->nama_jalan,
                    $l->user->desa ?? '-',
                    $l->user->name ?? '-',
                    $l->user->email ?? '-',
                    $l->panjang,
                    $l->lhr,
                    $l->jenis_kerusakan,
                    $l->jenis_perkerasan,
                    $l->status ?? 'pending',
                    $l->tanggal_laporan ? date('d/m/Y', strtotime($l->tanggal_laporan)) : '-'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
        
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Gagal export: ' . $e->getMessage());
    }
}
}