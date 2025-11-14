<?php

namespace App\Http\Controllers;

use App\Models\Gaji;
use App\Models\Karyawan;
use App\Models\Lembur;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class GajiController extends Controller
{
    public function index(Request $request)
    {
        $query = Gaji::with(['karyawan.jabatan', 'karyawan.rating', 'lembur']);

        // 👇 KARYAWAN: Hanya lihat gaji sendiri yang SUDAH DISERAHKAN
        if (Auth::user()->hasRole('karyawan')) {
            $karyawan = Karyawan::where('id_user', Auth::id())->first();
            if ($karyawan) {
                $query->where('id_karyawan', $karyawan->id_karyawan)
                      ->where('status', 'sudah_diserahkan'); // 👈 HANYA yang sudah diserahkan
            } else {
                $query->whereRaw('1 = 0');
            }
        }

      // 👇 MANAGER: Lihat SEMUA gaji divisi yang sama (belum & sudah diserahkan)
if (Auth::user()->hasRole('manager')) {
    $manager = Karyawan::where('id_user', Auth::id())->first();
    if ($manager) {
        $query->whereHas('karyawan', function($q) use ($manager) {
            $q->where('divisi', $manager->divisi)
              ->where('id_karyawan', '!=', $manager->id_karyawan);
        });
        // 👆 TIDAK ada filter status, jadi tampil semua
    } else {
        $query->whereRaw('1 = 0');
    }
}

        // 👇 ADMIN: Lihat semua gaji (sudah & belum diserahkan)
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

        // Filter status (untuk admin)
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $gaji = $query->orderBy('periode', 'desc')->paginate(10);

        return view('gaji.index', compact('gaji'));
    }

    public function create()
    {
        // 👇 MANAGER: Hanya bisa buat gaji untuk karyawan divisi yang sama
        if (Auth::user()->hasRole('manager')) {
            $manager = Karyawan::where('id_user', Auth::id())->first();
            if ($manager) {
                $karyawan = Karyawan::where('divisi', $manager->divisi)
                                    ->where('id_karyawan', '!=', $manager->id_karyawan)
                                    ->get();
            } else {
                $karyawan = collect();
            }
        } else {
            // Admin bisa buat gaji untuk semua karyawan
            $karyawan = Karyawan::all();
        }

        $lembur = Lembur::all();
        return view('gaji.create', compact('karyawan','lembur'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_karyawan' => 'required|exists:karyawan,id_karyawan',
            'id_lembur' => 'required|exists:lembur,id_lembur',
            'periode' => 'required|date_format:Y-m',
            'lama_lembur' => 'nullable|integer|min:0',
        ]);

        // 👇 VALIDASI: Manager tidak boleh input gaji sendiri
        if (Auth::user()->hasRole('manager')) {
            $manager = Karyawan::where('id_user', Auth::id())->first();
            if ($manager && $request->id_karyawan == $manager->id_karyawan) {
                return back()->withErrors([
                    'id_karyawan' => 'Anda tidak boleh memasukkan gaji sendiri!'
                ])->withInput();
            }

            // 👇 VALIDASI: Manager hanya boleh input gaji divisi yang sama
            $targetKaryawan = Karyawan::find($request->id_karyawan);
            if ($targetKaryawan && $targetKaryawan->divisi != $manager->divisi) {
                return back()->withErrors([
                    'id_karyawan' => 'Anda hanya boleh memasukkan gaji karyawan dari divisi yang sama!'
                ])->withInput();
            }
        }

        // VALIDASI POINT 11: Tidak boleh duplikasi
        $existingGaji = Gaji::where('id_karyawan', $request->id_karyawan)
                            ->where('periode', $request->periode)
                            ->exists();

        if ($existingGaji) {
            return back()->withErrors([
                'periode' => 'Gaji untuk karyawan ini pada periode tersebut sudah ada!'
            ])->withInput();
        }

        $karyawan = Karyawan::with(['jabatan','rating'])->findOrFail($request->id_karyawan);
        $lembur = Lembur::findOrFail($request->id_lembur);

        $lama_lembur = $request->lama_lembur ?? 0;
        $total_lembur = $lama_lembur * $lembur->tarif;
        $total_bonus = $karyawan->jabatan->gaji_pokok * $karyawan->rating->persentase_bonus;
        $total_tunjangan = $karyawan->jabatan->tunjangan;
        $total_pendapatan = $karyawan->jabatan->gaji_pokok + $total_lembur + $total_bonus + $total_tunjangan;

        Gaji::create([
            'id_karyawan' => $karyawan->id_karyawan,
            'id_lembur' => $lembur->id_lembur,
            'periode' => $request->periode,
            'lama_lembur' => $lama_lembur,
            'total_lembur' => $total_lembur,
            'total_bonus' => $total_bonus,
            'total_tunjangan' => $total_tunjangan,
            'total_pendapatan' => $total_pendapatan,
            'status' => 'belum_diserahkan', // 👈 Default: belum diserahkan
        ]);

        return redirect()->route('gaji.index')->with('success','Data gaji berhasil ditambahkan');
    }

    public function edit($id)
    {
        $gaji = Gaji::findOrFail($id);

        // Manager hanya bisa edit gaji divisi sendiri
        if (Auth::user()->hasRole('manager')) {
            $manager = Karyawan::where('id_user', Auth::id())->first();
            if ($manager && $gaji->karyawan->divisi != $manager->divisi) {
                abort(403, 'Anda tidak bisa edit gaji dari divisi lain.');
            }
        }

        if (Auth::user()->hasRole('manager')) {
            $manager = Karyawan::where('id_user', Auth::id())->first();
            if ($manager) {
                $karyawan = Karyawan::where('divisi', $manager->divisi)
                                    ->where('id_karyawan', '!=', $manager->id_karyawan)
                                    ->get();
            } else {
                $karyawan = collect();
            }
        } else {
            $karyawan = Karyawan::all();
        }

        $lembur = Lembur::all();
        return view('gaji.edit', compact('gaji','karyawan','lembur'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_karyawan' => 'required|exists:karyawan,id_karyawan',
            'id_lembur' => 'required|exists:lembur,id_lembur',
            'periode' => 'required|date_format:Y-m',
            'lama_lembur' => 'nullable|integer|min:0',
        ]);

        $gaji = Gaji::findOrFail($id);

        // Validasi Manager
        if (Auth::user()->hasRole('manager')) {
            $manager = Karyawan::where('id_user', Auth::id())->first();
            if ($manager && $request->id_karyawan == $manager->id_karyawan) {
                return back()->withErrors([
                    'id_karyawan' => 'Anda tidak boleh memasukkan gaji sendiri!'
                ])->withInput();
            }

            $targetKaryawan = Karyawan::find($request->id_karyawan);
            if ($targetKaryawan && $targetKaryawan->divisi != $manager->divisi) {
                return back()->withErrors([
                    'id_karyawan' => 'Anda hanya boleh mengupdate gaji karyawan dari divisi yang sama!'
                ])->withInput();
            }
        }

        $existingGaji = Gaji::where('id_karyawan', $request->id_karyawan)
                            ->where('periode', $request->periode)
                            ->where('id_gaji', '!=', $id)
                            ->exists();

        if ($existingGaji) {
            return back()->withErrors([
                'periode' => 'Gaji untuk karyawan ini pada periode tersebut sudah ada!'
            ])->withInput();
        }

        $karyawan = Karyawan::with(['jabatan','rating'])->findOrFail($request->id_karyawan);
        $lembur = Lembur::findOrFail($request->id_lembur);

        $lama_lembur = $request->lama_lembur ?? 0;
        $total_lembur = $lama_lembur * $lembur->tarif;
        $total_bonus = $karyawan->jabatan->gaji_pokok * $karyawan->rating->persentase_bonus;
        $total_tunjangan = $karyawan->jabatan->tunjangan;
        $total_pendapatan = $karyawan->jabatan->gaji_pokok + $total_lembur + $total_bonus + $total_tunjangan;

        $gaji->update([
            'id_karyawan' => $karyawan->id_karyawan,
            'id_lembur' => $lembur->id_lembur,
            'periode' => $request->periode,
            'lama_lembur' => $lama_lembur,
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

        // Manager hanya bisa hapus gaji divisi sendiri
        if (Auth::user()->hasRole('manager')) {
            $manager = Karyawan::where('id_user', Auth::id())->first();
            if ($manager && $gaji->karyawan->divisi != $manager->divisi) {
                abort(403, 'Anda tidak bisa menghapus gaji dari divisi lain.');
            }
        }

        $gaji->delete();
        return redirect()->route('gaji.index')->with('success','Data gaji berhasil dihapus');
    }

    // 👇 METHOD BARU: Serahkan Struk (khusus Admin)
    public function serahkan($id)
    {
        // Hanya admin yang boleh serahkan
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Hanya admin yang boleh menyerahkan struk gaji.');
        }

        $gaji = Gaji::findOrFail($id);

        if ($gaji->status == 'sudah_diserahkan') {
            return back()->with('warning', 'Gaji ini sudah diserahkan sebelumnya.');
        }

        $gaji->update([
            'status' => 'sudah_diserahkan',
            'diserahkan_at' => now(),
        ]);

        return back()->with('success', 'Struk gaji berhasil diserahkan ke ' . $gaji->karyawan->nama);
    }

    public function cetak($id)
    {
        $gaji = Gaji::with(['karyawan.jabatan', 'karyawan.rating', 'lembur'])->findOrFail($id);

        // Karyawan hanya bisa cetak gaji sendiri yang sudah diserahkan
        if (Auth::user()->hasRole('karyawan')) {
            $karyawan = Karyawan::where('id_user', Auth::id())->first();
            if (!$karyawan || $gaji->id_karyawan != $karyawan->id_karyawan) {
                abort(403, 'Anda tidak memiliki akses untuk mencetak slip gaji ini.');
            }
            if ($gaji->status != 'sudah_diserahkan') {
                abort(403, 'Gaji ini belum diserahkan oleh admin.');
            }
        }

        // Manager hanya bisa cetak gaji divisi sendiri yang sudah diserahkan
        if (Auth::user()->hasRole('manager')) {
            $manager = Karyawan::where('id_user', Auth::id())->first();
            if (!$manager || $gaji->karyawan->divisi != $manager->divisi) {
                abort(403, 'Anda hanya bisa mencetak slip gaji karyawan dari divisi yang sama.');
            }
            if ($gaji->status != 'sudah_diserahkan') {
                abort(403, 'Gaji ini belum diserahkan oleh admin.');
            }
        }

        $pdf = Pdf::loadView('gaji.slip', compact('gaji'));
        return $pdf->download('slip_gaji_'.$gaji->karyawan->nama.'_'.$gaji->periode.'.pdf');
    }

    // 👇 METHOD BARU: Daftar Gaji (untuk Manager & Karyawan lihat gaji sendiri)
public function daftarGaji(Request $request)
{
    // Cari karyawan yang terhubung dengan user yang login
    $karyawan = Karyawan::where('id_user', Auth::id())->first();
    
    if (!$karyawan) {
        return view('daftar-gaji.index', ['gaji' => collect()]);
    }

    // Hanya tampilkan gaji sendiri yang sudah diserahkan
    $query = Gaji::with(['karyawan.jabatan', 'karyawan.rating', 'lembur'])
                 ->where('id_karyawan', $karyawan->id_karyawan)
                 ->where('status', 'sudah_diserahkan');

    // Filter periode
    if ($request->has('periode') && $request->periode != '') {
        $query->where('periode', $request->periode);
    }

    $gaji = $query->orderBy('periode', 'desc')->paginate(10);

    return view('daftar-gaji.index', compact('gaji'));
}
}