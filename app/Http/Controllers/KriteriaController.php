<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\SubKriteriaPerkerasan;
use App\Models\SubKriteriaKondisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KriteriaController extends Controller
{
    // ==================== HALAMAN UTAMA ====================
    public function kelolaKriteria()
    {
        $kriteriaData = Kriteria::orderBy('kode_kriteria')->get();
        $subKriteriaData = SubKriteriaPerkerasan::orderBy('id')->get();
        $subKriteriaKondisiData = SubKriteriaKondisi::orderBy('id')->get();
        $totalBobotKriteria = Kriteria::sum('bobot');
        $totalBobotSub = SubKriteriaPerkerasan::sum('bobot');
        $totalBobotKondisi = SubKriteriaKondisi::sum('bobot');

        return view('admin.kelolaKriteria', compact(
            'kriteriaData',
            'subKriteriaData',
            'subKriteriaKondisiData',
            'totalBobotKriteria',
            'totalBobotSub',
            'totalBobotKondisi'
        ));
    }

    // ==================== KRITERIA ====================
    public function storeKriteria(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_kriteria' => 'required|string|max:10|unique:kriteria,kode_kriteria',
            'nama_kriteria' => 'required|string|max:100',
            'jenis_kriteria' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validasi gagal!');
        }

        $totalSekarang = Kriteria::sum('bobot');
        if (($totalSekarang + $request->bobot) > 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Total bobot kriteria tidak boleh melebihi 1.00!');
        }

        Kriteria::create([
            'kode_kriteria' => strtoupper($request->kode_kriteria),
            'nama_kriteria' => $request->nama_kriteria,
            'jenis_kriteria' => $request->jenis_kriteria,
            'bobot' => $request->bobot
        ]);

        return redirect()->route('admin.kelolaKriteria')
            ->with('success', 'Kriteria berhasil ditambahkan!');
    }

    public function updateKriteria(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'nama_kriteria' => 'required|string|max:100',
        'jenis_kriteria' => 'required|in:benefit,cost',
        'bobot' => 'required|numeric|min:0|max:1'
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput()->with('error', 'Validasi gagal!');
    }

    $kriteria = Kriteria::findOrFail($id);
    $totalLain = Kriteria::where('id', '!=', $id)->sum('bobot');
    if (($totalLain + $request->bobot) > 1) {
        return redirect()->back()->withInput()->with('error', 'Total bobot kriteria tidak boleh melebihi 1.00!');
    }

    $kriteria->update([
        'nama_kriteria' => $request->nama_kriteria,
        'jenis_kriteria' => $request->jenis_kriteria,
        'bobot' => $request->bobot
    ]);

    return redirect()->route('admin.kelolaKriteria')->with('success', 'Kriteria berhasil diperbarui!');
}
    public function destroyKriteria($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return redirect()->route('admin.kelolaKriteria')
            ->with('success', 'Kriteria berhasil dihapus!');
    }

    // ==================== SUBKRITERIA PERKERASAN ====================
    public function storeSubPerkerasan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Kriteria' => 'required|string|max:255',
            'bobot'    => 'required|numeric|min:0|max:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validasi gagal!');
        }

        $totalSekarang = SubKriteriaPerkerasan::sum('bobot');
        if (($totalSekarang + $request->bobot) > 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Total bobot subkriteria perkerasan tidak boleh melebihi 1.00!');
        }

        SubKriteriaPerkerasan::create([
            'Kriteria' => $request->Kriteria,
            'bobot'    => $request->bobot
        ]);

        return redirect()->route('admin.kelolaKriteria')
            ->with('success', 'Subkriteria perkerasan berhasil ditambahkan!');
    }

    public function updateSubPerkerasan(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'Kriteria' => 'required|string|max:255',
            'bobot'    => 'required|numeric|min:0|max:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validasi gagal!');
        }

        $sub = SubKriteriaPerkerasan::findOrFail($id);
        $totalLain = SubKriteriaPerkerasan::where('id', '!=', $id)->sum('bobot');
        if (($totalLain + $request->bobot) > 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Total bobot subkriteria perkerasan tidak boleh melebihi 1.00!');
        }

        $sub->update([
            'Kriteria' => $request->Kriteria,
            'bobot'    => $request->bobot
        ]);

        return redirect()->route('admin.kelolaKriteria')
            ->with('success', 'Subkriteria perkerasan berhasil diperbarui!');
    }

    public function destroySubPerkerasan($id)
    {
        $sub = SubKriteriaPerkerasan::findOrFail($id);
        $sub->delete();

        return redirect()->route('admin.kelolaKriteria')
            ->with('success', 'Subkriteria perkerasan berhasil dihapus!');
    }

    // ==================== SUBKRITERIA KONDISI ====================
    public function storeSubKondisi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kriteria' => 'required|string|max:255',
            'bobot'    => 'required|numeric|min:0|max:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validasi gagal!');
        }

        $totalSekarang = SubKriteriaKondisi::sum('bobot');
        if (($totalSekarang + $request->bobot) > 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Total bobot subkriteria kondisi tidak boleh melebihi 1.00!');
        }

        SubKriteriaKondisi::create([
            'kriteria' => $request->kriteria,
            'bobot'    => $request->bobot
        ]);

        return redirect()->route('admin.kelolaKriteria')
            ->with('success', 'Subkriteria kondisi berhasil ditambahkan!');
    }

    public function updateSubKondisi(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'kriteria' => 'required|string|max:255',
            'bobot'    => 'required|numeric|min:0|max:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validasi gagal!');
        }

        $sub = SubKriteriaKondisi::findOrFail($id);
        $totalLain = SubKriteriaKondisi::where('id', '!=', $id)->sum('bobot');
        if (($totalLain + $request->bobot) > 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Total bobot subkriteria kondisi tidak boleh melebihi 1.00!');
        }

        $sub->update([
            'kriteria' => $request->kriteria,
            'bobot'    => $request->bobot
        ]);

        return redirect()->route('admin.kelolaKriteria')
            ->with('success', 'Subkriteria kondisi berhasil diperbarui!');
    }

    public function destroySubKondisi($id)
    {
        $sub = SubKriteriaKondisi::findOrFail($id);
        $sub->delete();

        return redirect()->route('admin.kelolaKriteria')
            ->with('success', 'Subkriteria kondisi berhasil dihapus!');
    }
}