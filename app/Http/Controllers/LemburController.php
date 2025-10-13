<?php

namespace App\Http\Controllers;

use App\Models\Lembur;
use Illuminate\Http\Request;

class LemburController extends Controller
{
    public function index()
    {
        $lembur = Lembur::paginate(10);
        return view('lembur.index', compact('lembur'));
    }

    public function create()
    {
        return view('lembur.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tarif' => 'required|integer',
        ]);

        Lembur::create($request->all());
        return redirect()->route('lembur.index')->with('success','Lembur berhasil ditambahkan');
    }

    public function edit($id)
    {
        $lembur = Lembur::findOrFail($id);
        return view('lembur.edit', compact('lembur'));
    }

    public function update(Request $request, $id)
    {
        $lembur = Lembur::findOrFail($id);
        $lembur->update($request->all());
        return redirect()->route('lembur.index')->with('success','Lembur berhasil diupdate');
    }

    public function destroy($id)
    {
        $lembur = Lembur::findOrFail($id);
        $lembur->delete();
        return redirect()->route('lembur.index')->with('success','Lembur berhasil dihapus');
    }
}
