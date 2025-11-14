@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/table-style.css') }}">

<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-wallet2 me-2"></i>Daftar Gaji Saya</h2>
        </div>
    </div>

    {{-- Filter --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('daftar-gaji.index') }}" class="row g-3">
            <div class="col-md-3">
                <input type="month" name="periode" class="form-control" 
                       placeholder="Periode"
                       value="{{ request('periode') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-filter">
                    <i class="bi bi-search me-2"></i> Filter
                </button>
                <a href="{{ route('daftar-gaji.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    {{-- Tabel data --}}
    <div class="card table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-2"></i>Riwayat Gaji</span>
            <span class="badge-count">{{ $gaji->total() }} Total</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th width="50" class="text-center">No</th>
                            <th>Periode</th>
                            <th>Jabatan</th>
                            <th>Gaji Pokok</th>
                            <th>Bonus</th>
                            <th>Tunjangan</th>
                            <th>Lembur</th>
                            <th>Total Pendapatan</th>
                            <th>Tanggal Diterima</th>
                            <th width="120" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gaji as $index => $g)
                        <tr>
                            <td class="text-center fw-bold text-muted">
                                {{ $loop->iteration + ($gaji->currentPage() - 1) * $gaji->perPage() }}
                            </td>
                            <td class="fw-semibold">
                                {{ \Carbon\Carbon::parse($g->periode)->format('F Y') }}
                            </td>
                            <td>{{ $g->karyawan->jabatan->posisi }}</td>
                            <td>Rp {{ number_format($g->karyawan->jabatan->gaji_pokok, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($g->total_bonus, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($g->total_tunjangan, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($g->total_lembur, 0, ',', '.') }}</td>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($g->total_pendapatan, 0, ',', '.') }}
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $g->diserahkan_at ? $g->diserahkan_at->format('d/m/Y H:i') : '-' }}
                                </small>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('daftar-gaji.cetak', $g->id_gaji) }}" 
                                   class="btn btn-info btn-sm" 
                                   target="_blank"
                                   title="Cetak Slip Gaji">
                                    <i class="bi bi-printer me-1"></i>Cetak
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">
                                    Belum ada gaji yang diserahkan untuk Anda
                                </p>
                                <small class="text-muted">
                                    Gaji akan muncul setelah diserahkan oleh admin
                                </small>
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

    {{-- Info Box --}}
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Informasi:</strong> 
        Halaman ini menampilkan riwayat gaji Anda yang sudah diserahkan oleh admin. 
        Anda dapat mencetak slip gaji dengan klik tombol "Cetak".
    </div>
</div>
@endsection