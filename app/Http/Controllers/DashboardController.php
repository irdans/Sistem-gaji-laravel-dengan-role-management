<?php
namespace App\Http\Controllers;

use App\Models\Karyawan;


class DashboardController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::with('jabatan')->paginate(5);
        return view('dashboard', compact('karyawan'));
    }
}
