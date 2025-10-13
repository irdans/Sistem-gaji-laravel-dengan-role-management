@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/table-style.css') }}">

<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-briefcase-fill me-2"></i>Daftar Jabatan</h2>
        </div>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Search & Add Button --}}
    <div class="search-card">
        <div class="row align-items-end g-3">
            <div class="col-lg-4">
                <a href="{{ route('jabatan.create') }}" class="btn btn-add w-100">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Jabatan
                </a>
            </div>
            <div class="col-lg-8">
                <form method="GET" action="{{ route('jabatan.index') }}" class="row g-2">
                    <div class="col-9">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="form-control" placeholder="Cari posisi jabatan...">
                    </div>
                    <div class="col-3">
                        <button type="submit" class="btn btn-search w-100">
                            <i class="bi bi-search me-2"></i>Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Tabel data --}}
    <div class="card table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-2"></i>Data Jabatan</span>
            <span class="badge-count">{{ $jabatan->total() }} Total</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th width="60" class="text-center">No</th>
                            <th>Posisi</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            <th width="200" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jabatan as $j)
                            <tr>
                                <td class="text-center fw-bold text-muted">
                                    {{ $loop->iteration + ($jabatan->currentPage() - 1) * $jabatan->perPage() }}
                                </td>
                                <td class="fw-semibold">{{ ucfirst($j->posisi) }}</td>
                                <td>Rp {{ number_format($j->gaji_pokok, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($j->tunjangan, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('jabatan.edit', $j->id_jabatan) }}" class="btn btn-edit btn-sm me-1">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('jabatan.destroy', $j->id_jabatan) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                                            <i class="bi bi-trash-fill me-1"></i>Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-3 mb-0">Tidak ada data jabatan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($jabatan->hasPages())
            <div class="d-flex justify-content-center py-3 px-3 border-top">
                {{ $jabatan->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection