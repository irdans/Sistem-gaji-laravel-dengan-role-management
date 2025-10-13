@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/table-style.css') }}">
<style>
     .btn-edit {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.35rem 0.7rem;
        border-radius: 15px;
        transition: all 0.3s;
        font-size: 0.75rem;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.35rem 0.7rem;
        border-radius: 15px;
        transition: all 0.3s;
        font-size: 0.75rem;
    }

    .btn-print {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.35rem 0.7rem;
        border-radius: 15px;
        transition: all 0.3s;
        font-size: 0.75rem;
    }
</style>

<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-cash-stack me-2"></i>Daftar Gaji Karyawan</h2>
        </div>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Filter & Add Button --}}
    <div class="filter-card">
        <div class="row mb-3">
            <div class="col-md-12">
                <a href="{{ route('gaji.create') }}" class="btn btn-add">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Gaji
                </a>
            </div>
        </div>
        
        <form method="GET" action="{{ route('gaji.index') }}" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="form-control" placeholder="Cari nama karyawan...">
            </div>
            <div class="col-md-4">
                <input type="month" name="periode" value="{{ request('periode') }}" 
                       class="form-control" placeholder="Pilih periode">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-filter w-100">
                    <i class="bi bi-funnel-fill me-2"></i>Filter
                </button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('gaji.index') }}" class="btn btn-reset w-100">
                    <i class="bi bi-arrow-clockwise"></i>Reset
                </a>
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
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Periode</th>
                            <th class="text-center">Lama Lembur</th>
                            <th class="text-end">Total Lembur</th>
                            <th class="text-end">Total Bonus</th>
                            <th class="text-end">Total Tunjangan</th>
                            <th class="text-end">Total Pendapatan</th>
                            <th width="200" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($gaji as $g)
                            <tr>
                                <td class="text-center fw-bold text-muted">
                                    {{ $loop->iteration + ($gaji->currentPage() - 1) * $gaji->perPage() }}
                                </td>
                                <td>{{ ucfirst($g->karyawan->nama) }}</td>
                                <td>{{ ucfirst($g->karyawan->jabatan->posisi) }}</td>
                                <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $g->periode)->translatedFormat('F Y') }}</td>
                                <td class="text-center">{{ $g->lama_lembur }} jam</td>
                                <td class="text-end">Rp{{ number_format($g->total_lembur, 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($g->total_bonus, 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($g->total_tunjangan, 0, ',', '.') }}</td>
                                <td class="text-end total-pendapatan">Rp{{ number_format($g->total_pendapatan, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('gaji.edit', $g->id_gaji) }}" class="btn btn-edit btn-sm mb-1">
                                        <i class="bi bi-pencil me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('gaji.destroy', $g->id_gaji) }}" method="POST" style="display:inline-block" class="mb-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                    <a href="{{ route('gaji.cetak', $g->id_gaji) }}" target="_blank" class="btn btn-print btn-sm">
                                        <i class="bi bi-printer me-1"></i>PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-3 mb-0">Tidak ada data gaji</p>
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
</div>
@endsection