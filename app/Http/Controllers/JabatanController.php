<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
   public function index(Request $request)
{
    $query = Jabatan::query();

    // Filter pencarian berdasarkan posisi/nama jabatan
    if ($request->has('search') && $request->search != '') {
        $query->where('posisi', 'like', '%' . $request->search . '%');
    }

    $jabatan = $query->paginate(10);

    return view('jabatan.index', compact('jabatan'));
}


    public function create()
    {
        return view('jabatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'posisi' => 'required|string|max:50',
            'gaji_pokok' => 'required|integer',
            'tunjangan' => 'required|integer',
        ]);

        Jabatan::create($request->all());
        return redirect()->route('jabatan.index')->with('success','Jabatan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        return view('jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->update($request->all());
        return redirect()->route('jabatan.index')->with('success','Jabatan berhasil diupdate');
    }

    public function destroy($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->delete();
        return redirect()->route('jabatan.index')->with('success','Jabatan berhasil dihapus');
    }
}

