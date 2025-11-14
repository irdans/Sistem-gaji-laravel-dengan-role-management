@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/table-style.css') }}">

<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2>
                <i class="bi bi-cash-stack me-2"></i>
                @role('karyawan')
                    Daftar Gaji Saya
                @elserole('manager')
                    Gaji Karyawan (Divisi {{ Auth::user()->karyawan->divisi ?? '-' }})
                @else
                    Data Gaji Karyawan
                @endrole
            </h2>
        </div>
    </div>

    {{-- Success/Warning Messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
        </div>
    @endif

    {{-- Filter & Add Button --}}
    <div class="filter-card">
        {{-- Tombol Tambah untuk Admin & Manager --}}
        @role('admin|manager')
        <div class="row mb-3">
            <div class="col-md-12">
                <a href="{{ route('gaji.create') }}" class="btn btn-add">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Data Gaji
                </a>
            </div>
        </div>
        @endrole
        
        <form method="GET" action="{{ route('gaji.index') }}" class="row g-3">
            @role('admin|manager')
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari nama karyawan..." 
                       value="{{ request('search') }}">
            </div>
            @endrole
            
            <div class="col-md-2">
                <input type="month" name="periode" class="form-control" 
                       value="{{ request('periode') }}">
            </div>

            @role('admin')
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="belum_diserahkan" {{ request('status') == 'belum_diserahkan' ? 'selected' : '' }}>
                        Belum Diserahkan
                    </option>
                    <option value="sudah_diserahkan" {{ request('status') == 'sudah_diserahkan' ? 'selected' : '' }}>
                        Sudah Diserahkan
                    </option>
                </select>
            </div>
            @endrole

            <div class="col-md-3">
                <button type="submit" class="btn btn-filter">
                    <i class="bi bi-funnel-fill me-2"></i>Filter
                </button>
                <a href="{{ route('gaji.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    {{-- Tabel data --}}
    <div class="card table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-2"></i>Data Gaji</span>
            <span class="badge-count">{{ $gaji->total() }} Total</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th width="50" class="text-center">No</th>
                            <th>Nama Karyawan</th>
                            @role('admin|manager')
                            <th width="100">Divisi</th>
                            @endrole
                            <th>Jabatan</th>
                            <th>Periode</th>
                            <th>Gaji Pokok</th>
                            <th>Bonus</th>
                            <th>Tunjangan</th>
                            <th>Lembur</th>
                            <th>Total</th>
                            @role('admin')
                            <th width="140">Status</th>
                            @endrole
                            <th class="aksi-header text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gaji as $g)
                        <tr>
                            <td class="text-center fw-bold text-muted">
                                {{ $loop->iteration + ($gaji->currentPage() - 1) * $gaji->perPage() }}
                            </td>
                            <td class="fw-semibold">{{ $g->karyawan->nama }}</td>
                            @role('admin|manager')
                            <td>
                                @if($g->karyawan->divisi)
                                    <span class="badge bg-info">{{ $g->karyawan->divisi }}</span>
                                @else
                                    <span class="badge bg-secondary">-</span>
                                @endif
                            </td>
                            @endrole
                            <td>{{ $g->karyawan->jabatan->posisi }}</td>
                            <td>{{ \Carbon\Carbon::parse($g->periode)->format('M Y') }}</td>
                            <td>Rp {{ number_format($g->karyawan->jabatan->gaji_pokok, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($g->total_bonus, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($g->total_tunjangan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($g->total_lembur, 0, ',', '.') }}</td>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($g->total_pendapatan, 0, ',', '.') }}
                            </td>
                            
                            @role('admin')
                            <td class="text-center">
                                @if($g->status == 'sudah_diserahkan')
                                    <span class="badge bg-success mb-1">
                                        <i class="bi bi-check-circle"></i> Diserahkan
                                    </span>
                                    <small class="d-block text-muted" style="font-size: 0.7rem;">
                                        {{ $g->diserahkan_at ? $g->diserahkan_at->format('d/m/Y H:i') : '-' }}
                                    </small>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-clock"></i> Belum
                                    </span>
                                @endif
                            </td>
                            @endrole
                            
                            <td class="aksi-buttons text-center">
                                {{-- Tombol Cetak --}}
                                <a href="{{ route('gaji.cetak', $g->id_gaji) }}" 
                                   class="btn btn-info btn-sm me-1" 
                                   target="_blank"
                                   title="Cetak Slip Gaji">
                                    <i class="bi bi-printer"></i>
                                </a>
                                
                                {{-- Tombol Serahkan (Khusus Admin & Belum Diserahkan) --}}
                                @role('admin')
                                    @if($g->status == 'belum_diserahkan')
                                        <form action="{{ route('gaji.serahkan', $g->id_gaji) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Serahkan struk gaji ke {{ $g->karyawan->nama }}?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm me-1" title="Serahkan Struk">
                                                <i class="bi bi-send-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endrole
                                
                                {{-- Tombol Edit & Delete (Admin & Manager) --}}
                                @role('admin|manager')
                                <a href="{{ route('gaji.edit', $g->id_gaji) }}" 
                                   class="btn btn-edit btn-sm me-1"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('gaji.destroy', $g->id_gaji) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin hapus data gaji ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete btn-sm" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                                @endrole
                            </td>
                        </tr>
                        @empty
                        <tr>
                            @php
                                $colspan = 10; // Base columns
                                if(auth()->user()->hasRole('admin|manager')) $colspan += 1; // Divisi
                                if(auth()->user()->hasRole('admin')) $colspan += 1; // Status
                            @endphp
                            <td colspan="{{ $colspan }}" class="text-center py-5">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">
                                    @role('karyawan')
                                        Belum ada data gaji yang diserahkan untuk Anda
                                    @elserole('manager')
                                        Belum ada data gaji karyawan di divisi Anda
                                    @else
                                        Tidak ada data gaji
                                    @endrole
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($gaji->hasPages())
            <div class="d-flex justify-content-center py-3 px-3 border-top">
                {{ $gaji->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- Info untuk Manager --}}
    @role('manager')
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Informasi:</strong> Anda dapat mengelola gaji karyawan dari divisi yang sama dengan Anda. Untuk melihat gaji Anda sendiri, silakan ke menu "Daftar Gaji".
    </div>
    @endrole

    {{-- Info untuk Karyawan --}}
    @role('karyawan')
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Informasi:</strong> Anda hanya dapat melihat gaji yang sudah diserahkan oleh admin.
    </div>
    @endrole
</div>
@endsection