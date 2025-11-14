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
            {{-- Tombol Tambah hanya untuk Admin --}}
            @role('admin')
            <div class="col-lg-4">
                <a href="{{ route('jabatan.create') }}" class="btn btn-add w-100">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Jabatan
                </a>
            </div>
            @endrole
            
            <div class="col-lg-{{ auth()->user()->hasRole('admin') ? '8' : '12' }}">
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
                            {{-- Gaji Pokok & Tunjangan: Hide untuk Karyawan --}}
                            @role('admin')
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            @endrole
                            {{-- Kolom Aksi hanya untuk Admin --}}
                            @role('admin')
                            <th width="200" class="text-center">Aksi</th>
                            @endrole
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jabatan as $j)
                            <tr>
                                <td class="text-center fw-bold text-muted">
                                    {{ $loop->iteration + ($jabatan->currentPage() - 1) * $jabatan->perPage() }}
                                </td>
                                <td class="fw-semibold">{{ ucfirst($j->posisi) }}</td>
                                
                                {{-- Gaji Pokok & Tunjangan: Hanya Admin & Manager yang bisa lihat --}}
                                @role('admin')
                                <td>Rp {{ number_format($j->gaji_pokok, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($j->tunjangan, 0, ',', '.') }}</td>
                                @endrole
                                
                                {{-- Tombol Edit & Delete hanya untuk Admin --}}
                                @role('admin')
                                <td class="text-center">
                                    <a href="{{ route('jabatan.edit', $j->id_jabatan) }}" 
                                        class="btn btn-edit btn-sm me-1"
                                        title="Edit">
                                        <i class="bi bi-pencil-square me-1"></i>
                                    </a>
                                    <form action="{{ route('jabatan.destroy', $j->id_jabatan) }}" method="POST" style="display:inline-block">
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
                                @php
                                    $colspan = 2; // No + Posisi
                                    if(auth()->user()->hasRole('admin|manager')) $colspan += 2; // Gaji Pokok + Tunjangan
                                    if(auth()->user()->hasRole('admin')) $colspan += 1; // Aksi
                                @endphp
                                <td colspan="{{ $colspan }}" class="text-center py-5">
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

    {{-- Info untuk Karyawan --}}
    @role('karyawan')
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Informasi:</strong> Anda hanya dapat melihat nama jabatan tanpa detail gaji dan tunjangan.
    </div>
    @endrole

    {{-- Info untuk Manager --}}
    @role('manager')
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Informasi:</strong> Anda dapat melihat detail gaji dan tunjangan. Untuk menambah/mengedit data, silakan hubungi admin.
    </div>
    @endrole
</div>
@endsection