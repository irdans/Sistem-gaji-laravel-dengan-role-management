<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function index(Request $request)
{
    $query = Rating::query();

    if ($request->filled('search')) {
        $query->where('rating', 'like', '%' . $request->search . '%');
    }

    $rating = $query->paginate(10);

    return view('rating.index', compact('rating'));
}


    public function create()
    {
        return view('rating.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'rating' => 'required|integer|unique:rating,rating',
        'persentase_bonus' => 'required|numeric|min:0|max:1',
    ]);

    // Cek total persentase bonus
    $totalBonus = Rating::sum('persentase_bonus') + $request->persentase_bonus;
    if ($totalBonus > 1) {
        return redirect()->back()->withInput()->withErrors(['persentase_bonus' => 'Total persentase bonus tidak boleh melebihi 100%!']);
    }

    Rating::create($request->all());
    return redirect()->route('rating.index')->with('success','Rating berhasil ditambahkan');
}
    public function edit($id)
    {
        $rating = Rating::findOrFail($id);
        return view('rating.edit', compact('rating'));
    }

   public function update(Request $request, $id)
{
    $rating = Rating::findOrFail($id);

    $request->validate([
        'rating' => 'required|integer|unique:rating,rating,'.$id.',id_rating',
        'persentase_bonus' => 'required|numeric|min:0|max:1',
    ]);

    // Hitung total persentase bonus kecuali data yang sedang diedit
    $totalBonus = Rating::where('id_rating','!=',$id)->sum('persentase_bonus') + $request->persentase_bonus;
    if ($totalBonus > 1) {
        return redirect()->back()->withInput()->withErrors(['persentase_bonus' => 'Total persentase bonus tidak boleh melebihi 100%!']);
    }

    $rating->update($request->all());
    return redirect()->route('rating.index')->with('success','Rating berhasil diupdate');
}

    public function destroy($id)
    {
        $rating = Rating::findOrFail($id);
        $rating->delete();
        return redirect()->route('rating.index')->with('success','Rating berhasil dihapus');
    }
}
