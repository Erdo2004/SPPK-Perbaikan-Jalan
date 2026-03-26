<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Kriteria; 
use App\Models\RuasJalan;
use Illuminate\Support\Facades\DB;
use App\Models\Laporan;
use App\Models\User;
class AdminController extends Controller


{
    public function dashboard()
{
    // Total laporan dari tabel 'laporans'
    $totalLaporan = DB::table('laporans')->count();
    $laporanPerBulan = Laporan::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as bulan, count(*) as jumlah')
    ->groupBy('bulan')
    ->orderBy('bulan', 'desc')
    ->limit(12)
    ->get();
    // Menghitung jumlah pengguna online (aktif dalam 5 menit terakhir)
    $onlineUsers = User::where('role', 'kepala_desa')
    ->where('last_activity', '>=', now()->subMinutes(5))
    ->count();

    // Laporan bulan ini (asumsi kolom created_at, jika pakai tanggal_laporan sesuaikan)
    $laporanBulanIni = DB::table('laporans')
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count();

    // Total user terdaftar
    $totalUser =User::where('role', 'kepala_desa')->count();
    // Total desa aktif (berdasarkan kepala desa aktif)
    $totalDesaAktif = DB::table('users')
                        ->where('role', 'kepala_desa')
                        ->where('status', 'aktif')
                        ->distinct('desa')
                        ->count('desa');

    // Total semua desa (opsional: jika ada tabel desa master, gunakan itu. Jika tidak, gunakan distinct desa dari users)
    $totalDesa =User::where('role', 'kepala_desa')->count(); // atau DB::table('desas')->count();

    // Hitung jumlah laporan per status
    $statusCountRaw = DB::table('laporans')
                        ->select('status', DB::raw('count(*) as total'))
                        ->groupBy('status')
                        ->get();

    $statusCount = [];
    foreach ($statusCountRaw as $item) {
        $statusCount[$item->status] = $item->total;
    }

    // Default status
    $defaultStatus = ['pending' => 0, 'diproses' => 0, 'selesai' => 0, 'ditolak' => 0];
    $statusCount = array_merge($defaultStatus, $statusCount);

    // Jumlah kepala desa aktif
    $totalKadesAktif = DB::table('users')
                         ->where('role', 'kepala_desa')
                         ->where('status', 'aktif')
                         ->count();

    return view('admin.dashboard', compact(
        'totalLaporan',
        'onlineUsers',
        'laporanBulanIni',
        'totalUser',
        'totalDesaAktif',
        'totalDesa',
        'statusCount',
        'totalKadesAktif',
        'laporanPerBulan'

    ));
}
    public function kelolaLaporan()
{
    $laporan = DB::table('laporans')
                ->join('users', 'laporans.user_id', '=', 'users.id')
                ->select('laporans.*', 'users.name as nama_pelapor', 'users.email as email_pelapor', 'users.desa as desa_pelapor')
                ->orderBy('laporans.created_at', 'desc')
                ->get();
    
    // Atau jika menggunakan model Laporan dengan relasi
    // $laporan = Laporan::with('user')->orderBy('created_at', 'desc')->get();
    
    return view('admin.kelolaLaporan', compact('laporan'));
}
   
//   public function hasilPerhitungan()
//     {
//         return view('admin.hasilPerhitungan');
//     }

   
    /**
     * Menampilkan data jalan
     */
    public function kelolaJalan()
    {
        Carbon::setLocale('id');
        $tanggalSekarang = Carbon::now()->translatedFormat('l, d F Y');

        // AMBIL DATA DARI DATABASE
        $data_jalan = RuasJalan::all();

        // Transform data untuk menyesuaikan dengan tampilan yang sudah ada
        $jalan = $data_jalan->map(function ($item) {
            return [
                'id' => $item->id,
                'kode_jalan' => 'Jal-' . str_pad($item->id, 3, '0', STR_PAD_LEFT),
                'nama_jalan' => $item->Nama_Ruas,
                'kecamatan' => $item->Kecamatan,
                'panjang_kerusakan' => $item->rusak_ringan_km + $item->rusak_berat_km + $item->sedang_km,
                'jenis_perkerasan' => $this->getJenisPerkerasanDominan($item),
                'lhr' => $item->lhr,
                'tingkat_kerusakan' => $this->getTingkatKerusakan($item),
                'deskripsi' => $this->generateDeskripsi($item),
                'status' => $this->getStatus($item),
                'tanggal_laporan' => $item->created_at ? $item->created_at->format('d/m/Y') : Carbon::now()->format('d/m/Y'),
                // Data tambahan
                'panjang_ruas' => $item->Panjang_ruas,
                'lebar_ruas' => $item->Lebar_ruas,
                'hotmix' => $item->Hotmix,
                'lapen' => $item->Lapen,
                'beton' => $item->Beton,
                'telford' => $item->Telford,
                'tanah' => $item->Tanah,
                'baik_km' => $item->baik_km,
                'baik_persen' => $item->baik_persen,
                'sedang_km' => $item->sedang_km,
                'sedang_persen' => $item->sedang_persen,
                'rusak_ringan_km' => $item->rusak_ringan_km,
                'rusak_ringan_persen' => $item->rusak_ringan_persen,
                'rusak_berat_km' => $item->rusak_berat_km,
                'rusak_berat_persen' => $item->rusak_berat_persen,
                'akses' => $item->akses
            ];
        });
        
        return view('admin.kelolaJalan', compact('jalan', 'tanggalSekarang'));
    }

    /**
     * Menyimpan data jalan baru
     */
    public function tambahJalan(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama_jalan' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'panjang_ruas' => 'required|numeric|min:0',
            'lebar_ruas' => 'required|numeric|min:0',
            'jenis_perkerasan' => 'required|string|in:Hotmix,Lapen,Beton,Telford,Tanah',
            'panjang_perkerasan' => 'required|numeric|min:0',
            'lhr' => 'required|integer|min:0',
            'baik_km' => 'required|numeric|min:0',
            'baik_persen' => 'required|numeric|min:0|max:100',
            'sedang_km' => 'required|numeric|min:0',
            'sedang_persen' => 'required|numeric|min:0|max:100',
            'rusak_ringan_km' => 'required|numeric|min:0',
            'rusak_ringan_persen' => 'required|numeric|min:0|max:100',
            'rusak_berat_km' => 'required|numeric|min:0',
            'rusak_berat_persen' => 'required|numeric|min:0|max:100',
            'akses' => 'required|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            // Siapkan data untuk disimpan
            $data = [
                'Nama_Ruas' => $request->nama_jalan,
                'Kecamatan' => $request->kecamatan,
                'Panjang_ruas' => $request->panjang_ruas,
                'Lebar_ruas' => $request->lebar_ruas,
                'lhr' => $request->lhr,
                'baik_km' => $request->baik_km,
                'baik_persen' => $request->baik_persen,
                'sedang_km' => $request->sedang_km,
                'sedang_persen' => $request->sedang_persen,
                'rusak_ringan_km' => $request->rusak_ringan_km,
                'rusak_ringan_persen' => $request->rusak_ringan_persen,
                'rusak_berat_km' => $request->rusak_berat_km,
                'rusak_berat_persen' => $request->rusak_berat_persen,
                'akses' => $request->akses,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];

            // Set nilai perkerasan berdasarkan jenis yang dipilih
            $perkerasanFields = ['Hotmix', 'Lapen', 'Beton', 'Telford', 'Tanah'];
            foreach ($perkerasanFields as $field) {
                $data[$field] = 0;
            }
            $data[$request->jenis_perkerasan] = $request->panjang_perkerasan;

            // Simpan ke database
            RuasJalan::create($data);

            DB::commit();

            return redirect()->route('admin.kelolaJalan')
                ->with('success', 'Data jalan berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menambahkan data: ' . $e->getMessage())
                ->withInput();
        }
    }

 //Mengupdate data jalan
 
public function updateJalan(Request $request, $id)
{
    // Validasi data
    $request->validate([
        'Nama_Ruas' => 'required|string|max:255',
        'Kecamatan' => 'required|string|max:255',
        'Panjang_ruas' => 'required|numeric|min:0',
        'Lebar_ruas' => 'required|numeric|min:0',
        'Hotmix' => 'nullable|numeric|min:0',
        'Lapen' => 'nullable|numeric|min:0',
        'Beton' => 'nullable|numeric|min:0',
        'Telford' => 'nullable|numeric|min:0',
        'Tanah' => 'nullable|numeric|min:0',
        'baik_km' => 'nullable|numeric|min:0',
        'sedang_km' => 'nullable|numeric|min:0',
        'rusak_ringan_km' => 'nullable|numeric|min:0',
        'rusak_berat_km' => 'nullable|numeric|min:0',
        'lhr' => 'nullable|integer|min:0',
        'akses' => 'nullable|string|max:50',
    ]);

    try {
        // Cari data yang akan diupdate
        $jalan = RuasJalan::findOrFail($id);

        // Siapkan data untuk diupdate
        $data = [
            'Nama_Ruas' => $request->Nama_Ruas,
            'Kecamatan' => $request->Kecamatan,
            'Panjang_ruas' => $request->Panjang_ruas,
            'Lebar_ruas' => $request->Lebar_ruas,
            'Hotmix' => $request->Hotmix ?? 0,
            'Lapen' => $request->Lapen ?? 0,
            'Beton' => $request->Beton ?? 0,
            'Telford' => $request->Telford ?? 0,
            'Tanah' => $request->Tanah ?? 0,
            'baik_km' => $request->baik_km ?? 0,
            'sedang_km' => $request->sedang_km ?? 0,
            'rusak_ringan_km' => $request->rusak_ringan_km ?? 0,
            'rusak_berat_km' => $request->rusak_berat_km ?? 0,
            'lhr' => $request->lhr ?? 0,
            'akses' => $request->akses ?? ''
        ];

        // Update data
        $jalan->update($data);

        return redirect()->route('admin.kelolaJalan')
            ->with('success', 'Data jalan berhasil diupdate!');
            
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Gagal mengupdate data: ' . $e->getMessage())
            ->withInput();
    }
}

    /**
     * Menghapus data jalan
     */
    public function hapusJalan($id)
    {
        try {
            DB::beginTransaction();

            // Cari dan hapus data
            $jalan = RuasJalan::findOrFail($id);
            $jalan->delete();

            DB::commit();

            return redirect()->route('admin.kelolaJalan')
                ->with('success', 'Data jalan berhasil dihapus!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Mendapatkan jenis perkerasan dominan
     */
    private function getJenisPerkerasanDominan($item)
    {
        $perkerasan = [
            'Hotmix' => $item->Hotmix ?? 0,
            'Lapen' => $item->Lapen ?? 0,
            'Beton' => $item->Beton ?? 0,
            'Telford' => $item->Telford ?? 0,
            'Tanah' => $item->Tanah ?? 0
        ];
        
        $maxValue = max($perkerasan);
        $dominantType = array_search($maxValue, $perkerasan);
        
        return $maxValue > 0 ? $dominantType : 'Tidak Ada';
    }

    /**
     * Mendapatkan tingkat kerusakan berdasarkan kondisi
     */
    private function getTingkatKerusakan($item)
    {
        if ($item->rusak_berat_km > 0) {
            return 'Berat';
        } elseif ($item->rusak_ringan_km > 0) {
            return 'Ringan';
        } elseif ($item->sedang_km > 0) {
            return 'Sedang';
        } else {
            return 'Baik';
        }
    }

    /**
     * Mendapatkan status berdasarkan kondisi
     */
    private function getStatus($item)
    {
        if ($item->rusak_berat_km > 0) {
            return 'Menunggu Review';
        } elseif ($item->rusak_ringan_km > 0 || $item->sedang_km > 0) {
            return 'Diproses';
        } else {
            return 'Selesai';
        }
    }

    /**
     * Generate deskripsi jalan
     */
    private function generateDeskripsi($item)
    {
        $deskripsi = [];
        
        if ($item->rusak_berat_km > 0) {
            $deskripsi[] = "Kerusakan berat sepanjang " . number_format($item->rusak_berat_km, 2) . " km (" . number_format($item->rusak_berat_persen, 2) . "%)";
        }
        if ($item->rusak_ringan_km > 0) {
            $deskripsi[] = "Kerusakan ringan sepanjang " . number_format($item->rusak_ringan_km, 2) . " km (" . number_format($item->rusak_ringan_persen, 2) . "%)";
        }
        if ($item->sedang_km > 0) {
            $deskripsi[] = "Kondisi sedang sepanjang " . number_format($item->sedang_km, 2) . " km (" . number_format($item->sedang_persen, 2) . "%)";
        }
        if ($item->baik_km > 0) {
            $deskripsi[] = "Kondisi baik sepanjang " . number_format($item->baik_km, 2) . " km (" . number_format($item->baik_persen, 2) . "%)";
        }
        
        $deskripsi[] = "Total panjang ruas: " . number_format($item->Panjang_ruas, 2) . " km";
        $deskripsi[] = "Lebar: " . number_format($item->Lebar_ruas, 2) . " m";
        $deskripsi[] = "LHR: " . number_format($item->lhr, 0, ',', '.') . " kendaraan/hari";
        
        return implode(', ', $deskripsi) . ".";
    }

    /**
     * Filter berdasarkan kecamatan
     */
    public function filterByKecamatan($kecamatan)
    {
        $jalan = RuasJalan::where('Kecamatan', $kecamatan)->get();
        $jalan = $this->transformData($jalan);
        $tanggalSekarang = Carbon::now()->format('d/m/Y');
        
        return view('admin.kelolaJalan', compact('jalan', 'tanggalSekarang'));
    }

    /**
     * Filter berdasarkan tingkat kerusakan
     */
    public function filterByTingkatKerusakan($tingkat)
    {
        $jalan = RuasJalan::all()->filter(function ($item) use ($tingkat) {
            return $this->getTingkatKerusakan($item) == $tingkat;
        });
        
        $jalan = $this->transformData($jalan);
        $tanggalSekarang = Carbon::now()->format('d/m/Y');
        
        return view('admin.kelolaJalan', compact('jalan', 'tanggalSekarang'));
    }

    /**
     * Transformasi data untuk view
     */
    private function transformData($data)
    {
        return $data->map(function ($item) {
            return [
                'id' => $item->id,
                'kode_jalan' => 'Jal-' . str_pad($item->id, 3, '0', STR_PAD_LEFT),
                'nama_jalan' => $item->Nama_Ruas,
                'kecamatan' => $item->Kecamatan,
                'panjang_kerusakan' => $item->rusak_ringan_km + $item->rusak_berat_km + $item->sedang_km,
                'jenis_perkerasan' => $this->getJenisPerkerasanDominan($item),
                'lhr' => $item->lhr,
                'tingkat_kerusakan' => $this->getTingkatKerusakan($item),
                'deskripsi' => $this->generateDeskripsi($item),
                'status' => $this->getStatus($item),
                'tanggal_laporan' => $item->created_at ? $item->created_at->format('d/m/Y') : Carbon::now()->format('d/m/Y'),
                'panjang_ruas' => $item->Panjang_ruas,
                'lebar_ruas' => $item->Lebar_ruas,
                'hotmix' => $item->Hotmix,
                'lapen' => $item->Lapen,
                'beton' => $item->Beton,
                'telford' => $item->Telford,
                'tanah' => $item->Tanah,
                'baik_km' => $item->baik_km,
                'baik_persen' => $item->baik_persen,
                'sedang_km' => $item->sedang_km,
                'sedang_persen' => $item->sedang_persen,
                'rusak_ringan_km' => $item->rusak_ringan_km,
                'rusak_ringan_persen' => $item->rusak_ringan_persen,
                'rusak_berat_km' => $item->rusak_berat_km,
                'rusak_berat_persen' => $item->rusak_berat_persen,
                'akses' => $item->akses
            ];
        });
    }

    /**
     * Mendapatkan detail jalan berdasarkan ID
     */
    /**
 * Mendapatkan detail jalan berdasarkan ID
 */
public function getDetailJalan($id)
{
    try {
        $jalan = RuasJalan::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $jalan->id,
                'Nama_Ruas' => $jalan->Nama_Ruas,
                'Kecamatan' => $jalan->Kecamatan,
                'Panjang_ruas' => $jalan->Panjang_ruas,
                'Lebar_ruas' => $jalan->Lebar_ruas,
                'Hotmix' => $jalan->Hotmix,
                'Lapen' => $jalan->Lapen,
                'Beton' => $jalan->Beton,
                'Telford' => $jalan->Telford,
                'Tanah' => $jalan->Tanah,
                'baik_km' => $jalan->baik_km,
                'sedang_km' => $jalan->sedang_km,
                'rusak_ringan_km' => $jalan->rusak_ringan_km,
                'rusak_berat_km' => $jalan->rusak_berat_km,
                'lhr' => $jalan->lhr,
                'akses' => $jalan->akses
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Data tidak ditemukan: ' . $e->getMessage()
        ], 404);
    }
}
public function edit($id){
    $data_jalan = RuasJalan::findOrFail($id);
    return response()->json($data_jalan);
}





}