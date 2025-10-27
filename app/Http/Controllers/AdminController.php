<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
class AdminController extends Controller
{
    public function dashboard()
    {
        // arahkan ke view resources/views/admin/dashboard.blade.php
        return view('admin.dashboard');
    }
    public function kelolaLaporan()
    {
        // data dummy (ganti dengan query DB nanti)
        $laporan = [
            [
                'id' => 'RPT-001',
                'lokasi' => 'Jl. Raya Sukamaju',
                'desa' => 'Sukamaju',
                'pelapor' => 'Kepala Desa Sukamaju',
                'kerusakan' => 'Berlubang (Aspal)',
                'dimensi' => '100m x 6m',
                'prioritas' => 'Tinggi',
                'status' => 'Menunggu Review',
                'tanggal' => '2024-01-20'
            ],
            [
                'id' => 'RPT-002',
                'lokasi' => 'Jl. Pahlawan',
                'desa' => 'Mekarjaya',
                'pelapor' => 'Kepala Desa Mekarjaya',
                'kerusakan' => 'Retak-retak (Beton)',
                'dimensi' => '50m x 4m',
                'prioritas' => 'Sedang',
                'status' => 'Diproses',
                'tanggal' => '2024-02-10'
            ]
        ];

        return view('admin.kelolaLaporan', compact('laporan'));
    }
    
   public function prioritasJalan()
{
    $jalan = [
        [
            'id' => 'JL-001',
            'nama' => 'Jl. Raya Sukamaju',
            'kecamatan' => 'Bejen',
            'kerusakan' => 'Berlubang (Aspal)',
            'dimensi' => '100m x 6m',
            'prioritas' => 'Tinggi',
            'status' => 'Menunggu Review',
            'tanggal' => '20/01/2024'
        ],
        [
            'id' => 'JL-002',
            'nama' => 'Jl. Desa Selosabrang',
            'kecamatan' => 'Selosabrang',
            'kerusakan' => 'Retak Halus',
            'dimensi' => '200m x 5m',
            'prioritas' => 'Sedang',
            'status' => 'Diproses',
            'tanggal' => '15/02/2024'
        ]
    ];

    return view('admin.prioritasJalan', compact('jalan'));
}

 public function index()
    {
        // Atur timezone ke Indonesia
        Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');

        $tanggalSekarang = Carbon::now()->translatedFormat('l, d F Y');

        $laporan = [
            [
                'nama' => 'Jl. Raya Sukamaju',
                'desa' => 'Desa Sukamaju',
                'kerusakan' => 'Berlubang',
                'status' => 'Menunggu Review',
                'prioritas' => 'Tinggi',
                'tanggal' => '20/1/2024',
                'pelapor' => 'Kepala Desa Sukamaju',
            ],
            [
                'nama' => 'Jl. Makmur Sentral',
                'desa' => 'Desa Makmur',
                'kerusakan' => 'Retak',
                'status' => 'Disetujui',
                'prioritas' => 'Sedang',
                'tanggal' => '19/1/2024',
                'pelapor' => 'Kepala Desa Makmur',
            ],
            [
                'nama' => 'Jl. Sejahtera Utama',
                'desa' => 'Desa Sejahtera',
                'kerusakan' => 'Bergelombang',
                'status' => 'Dalam Proses',
                'prioritas' => 'Rendah',
                'tanggal' => '18/1/2024',
                'pelapor' => 'Kepala Desa Sejahtera',
            ],
        ];

        return view('admin.dashboard', compact('laporan', 'tanggalSekarang'));
    }

   public function analisis()
    {
        // Buat tanggal dalam bahasa Indonesia
        Carbon::setLocale('id');
        $tanggalSekarang = Carbon::now()->translatedFormat('l, d F Y');

        // Data dummy untuk ditampilkan
        $laporan = [
            ['nama' => 'Jl. Raya Sukamaju', 'desa' => 'Desa Sukamaju', 'kerusakan' => 'Berlubang', 'status' => 'Menunggu Review', 'prioritas' => 'Tinggi', 'tanggal' => '20 Januari 2025', 'pelapor' => 'Kepala Desa Sukamaju'],
            ['nama' => 'Jl. Makmur Sentral', 'desa' => 'Desa Makmur', 'kerusakan' => 'Retak', 'status' => 'Disetujui', 'prioritas' => 'Sedang', 'tanggal' => '19 Januari 2025', 'pelapor' => 'Kepala Desa Makmur'],
            ['nama' => 'Jl. Sejahtera Utama', 'desa' => 'Desa Sejahtera', 'kerusakan' => 'Bergelombang', 'status' => 'Dalam Proses', 'prioritas' => 'Rendah', 'tanggal' => '18 Januari 2025', 'pelapor' => 'Kepala Desa Sejahtera'],
        ];

        return view('admin.analisis', compact('tanggalSekarang', 'laporan'));
    }

}

