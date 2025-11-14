@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/table-style.css') }}">

<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-star-fill me-2"></i>Daftar Rating</h2>
        </div>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Search & Add Button --}}
    <div class="filter-card">
        <div class="row align-items-end g-3">
            {{-- Tombol Tambah hanya untuk Admin --}}
            @role('admin')
            <div class="col-lg-4">
                <a href="{{ route('rating.create') }}" class="btn btn-add w-100">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Rating
                </a>
            </div>
            @endrole
            
            <div class="col-lg-{{ auth()->user()->hasRole('admin') ? '8' : '12' }}">
                <form method="GET" action="{{ route('rating.index') }}" class="row g-2">
                    <div class="col-9">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="form-control" placeholder="Cari rating...">
                    </div>
                    <div class="col-3">
                        <button type="submit" class="btn btn-filter w-100">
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
            <span><i class="bi bi-table me-2"></i>Data Rating</span>
            <span class="badge-count">{{ $rating->total() }} Total</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th width="80" class="text-center">No</th>
                            <th>Rating</th>
                            <th>Persentase Bonus</th>
                            {{-- Kolom Aksi hanya untuk Admin --}}
                            @role('admin')
                            <th width="220" class="text-center">Aksi</th>
                            @endrole
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rating as $r)
                            <tr>
                                <td class="text-center fw-bold text-muted">
                                    {{ $loop->iteration + ($rating->currentPage() - 1) * $rating->perPage() }}
                                </td>
                                <td class="fw-semibold">{{ $r->rating }}</td>
                                <td>
                                    <span class="badge-bonus">
                                        <i class="bi bi-gift-fill me-1"></i>{{ $r->persentase_bonus * 100 }}%
                                    </span>
                                </td>
                                
                                {{-- Tombol Edit & Delete hanya untuk Admin --}}
                                @role('admin')
                                <td class="text-center">
                                    <a href="{{ route('rating.edit', $r->id_rating) }}" 
                                        class="btn btn-edit btn-sm me-1"
                                        title="Edit">
                                        <i class="bi bi-pencil-square me-1"></i>
                                    </a>
                                    <form action="{{ route('rating.destroy', $r->id_rating) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete btn-sm" 
                                        onclick="return confirm('Yakin hapus data ini?')"
                                        title="Hapus">
                                            <i class="bi bi-trash-fill me-1"></i>
                                        </button>
                                    </form>
                                </td>
                                @endrole
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->hasRole('admin') ? '4' : '3' }}" class="text-center py-5">
                                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-3 mb-0">Tidak ada data rating</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($rating->hasPages())
            <div class="d-flex justify-content-center py-3 px-3 border-top">
                {{ $rating->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- Info untuk Manager & Karyawan --}}
    @role('manager|karyawan')
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Informasi:</strong> Anda hanya dapat melihat data rating. Untuk menambah/mengedit data, silakan hubungi admin.
    </div>
    @endrole
</div>
@endsection