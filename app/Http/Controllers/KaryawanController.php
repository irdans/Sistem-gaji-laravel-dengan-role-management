<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Jabatan;
use App\Models\Rating;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
   public function index(Request $request)
{
    $query = Karyawan::with(['jabatan','rating']);

    // Filter nama (search)
    if ($request->has('search') && $request->search != '') {
        $query->where('nama', 'like', '%'.$request->search.'%');
    }

    // Filter jabatan
    if ($request->has('id_jabatan') && $request->id_jabatan != '') {
        $query->where('id_jabatan', $request->id_jabatan);
    }

    // Filter rating
    if ($request->has('id_rating') && $request->id_rating != '') {
        $query->where('id_rating', $request->id_rating);
    }

    $karyawan = $query->paginate(10);

    // data untuk select box
    $jabatan = \App\Models\Jabatan::all();
    $rating = \App\Models\Rating::all();

    return view('karyawan.index', compact('karyawan','jabatan','rating'));
}


    public function create()
    {
        $jabatan = Jabatan::all();
        $rating = Rating::all();
        return view('karyawan.create', compact('jabatan','rating'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
            'id_rating' => 'required|exists:rating,id_rating',
            'divisi' => 'required|string|max:20',
            'alamat' => 'required|string',
            'umur' => 'required|integer',
            'jenkel' => 'required|string',
            'status' => 'required|string',
        ]);

        Karyawan::create($request->all());
        return redirect()->route('karyawan.index')->with('success','Karyawan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $jabatan = Jabatan::all();
        $rating = Rating::all();
        return view('karyawan.edit', compact('karyawan','jabatan','rating'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->update($request->all());
        return redirect()->route('karyawan.index')->with('success','Karyawan berhasil diupdate');
    }

    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success','Karyawan berhasil dihapus');
    }
}
