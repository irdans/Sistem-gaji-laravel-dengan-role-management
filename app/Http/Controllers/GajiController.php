<?php

namespace App\Http\Controllers;

use App\Models\Gaji;
use App\Models\Karyawan;
use App\Models\Lembur;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class GajiController extends Controller
{
    public function index(Request $request)
{
    $query = Gaji::with(['karyawan.jabatan', 'karyawan.rating', 'lembur']);

    // Filter nama karyawan
    if ($request->has('search') && $request->search != '') {
        $query->whereHas('karyawan', function($q) use ($request) {
            $q->where('nama', 'like', '%'.$request->search.'%');
        });
    }

    // Filter periode
    if ($request->has('periode') && $request->periode != '') {
        $query->where('periode', $request->periode);
    }

    $gaji = $query->paginate(10);

    return view('gaji.index', compact('gaji'));
}


    public function create()
    {
        $karyawan = Karyawan::all();
        $lembur = Lembur::all();
        return view('gaji.create', compact('karyawan','lembur'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_karyawan' => 'required|exists:karyawan,id_karyawan',
            'id_lembur' => 'required|exists:lembur,id_lembur',
            'periode' =>  'required|date_format:Y-m',
            'lama_lembur' => 'nullable|integer',
        ]);

        $karyawan = Karyawan::with(['jabatan','rating'])->findOrFail($request->id_karyawan);
        $lembur = Lembur::findOrFail($request->id_lembur);

        $total_lembur = $request->lama_lembur * $lembur->tarif;
        $total_bonus = $karyawan->jabatan->gaji_pokok * $karyawan->rating->persentase_bonus;
        $total_tunjangan = $karyawan->jabatan->tunjangan;
        $total_pendapatan = $karyawan->jabatan->gaji_pokok + $total_lembur + $total_bonus + $total_tunjangan;

        Gaji::create([
            'id_karyawan' => $karyawan->id_karyawan,
            'id_lembur' => $lembur->id_lembur,
            'periode' => $request->periode,
            'lama_lembur' => $request->lama_lembur,
            'total_lembur' => $total_lembur,
            'total_bonus' => $total_bonus,
            'total_tunjangan' => $total_tunjangan,
            'total_pendapatan' => $total_pendapatan,
        ]);

        return redirect()->route('gaji.index')->with('success','Data gaji berhasil ditambahkan');
    }

    public function edit($id)
    {
    $gaji = Gaji::findOrFail($id);
    $karyawan = Karyawan::all();
    $lembur = Lembur::all();
    return view('gaji.edit', compact('gaji','karyawan','lembur'));
    }

    public function update(Request $request, $id)
    {
    $request->validate([
        'id_karyawan' => 'required|exists:karyawan,id_karyawan',
        'id_lembur' => 'required|exists:lembur,id_lembur',
        'periode' =>  'required|date_format:Y-m',
        'lama_lembur' => 'nullable|integer',
    ]);

    $gaji = Gaji::findOrFail($id);

    $karyawan = Karyawan::with(['jabatan','rating'])->findOrFail($request->id_karyawan);
    $lembur = Lembur::findOrFail($request->id_lembur);

    // hitung ulang total
    $total_lembur = $request->lama_lembur * $lembur->tarif;
    $total_bonus = $karyawan->jabatan->gaji_pokok * $karyawan->rating->persentase_bonus;
    $total_tunjangan = $karyawan->jabatan->tunjangan;
    $total_pendapatan = $karyawan->jabatan->gaji_pokok + $total_lembur + $total_bonus + $total_tunjangan;

    $gaji->update([
        'id_karyawan' => $karyawan->id_karyawan,
        'id_lembur' => $lembur->id_lembur,
        'periode' => $request->periode,
        'lama_lembur' => $request->lama_lembur,
        'total_lembur' => $total_lembur,
        'total_bonus' => $total_bonus,
        'total_tunjangan' => $total_tunjangan,
        'total_pendapatan' => $total_pendapatan,
    ]);

    return redirect()->route('gaji.index')->with('success','Data gaji berhasil diperbarui');
    }

    public function destroy($id)
    {
        $gaji = Gaji::findOrFail($id);
        $gaji->delete();
        return redirect()->route('gaji.index')->with('success','Data gaji berhasil dihapus');
    }

    public function cetak($id)
    {
    $gaji = Gaji::with(['karyawan.jabatan', 'karyawan.rating', 'lembur'])->findOrFail($id);

    $pdf = Pdf::loadView('gaji.slip', compact('gaji'));
    return $pdf->download('slip_gaji_'.$gaji->karyawan->nama.'_'.$gaji->periode.'.pdf');
    }

}
