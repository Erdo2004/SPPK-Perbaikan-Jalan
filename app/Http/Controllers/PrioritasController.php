<?php

namespace App\Http\Controllers;

use App\Models\RuasJalan;
use Illuminate\Http\Request;

class PrioritasController extends Controller
{
    public function prioritasJalan()
    {
        // Ambil semua data jalan
        $jalan = RuasJalan::all();

        // Ambil daftar kecamatan unik
        $kecamatanList = RuasJalan::select('kecamatan')
            ->distinct()
            ->pluck('kecamatan');

        return view('admin.prioritasJalan', compact('jalan', 'kecamatanList'));
    }
     public function hitungVikor()
    {
        // Logika untuk perhitungan VIKOR
        return view('admin.vikor.hitung');
    }
    
    public function hasiVikor()
    {
        // Logika untuk menampilkan hasil VIKOR
        return view('admin.vikor.hasil');
    }
}



  