<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

class HasilPerhitunganController extends Controller
{
    public function hasilPerhitungan()
    {
        return view('admin.hasilPerhitungan');
    }
}