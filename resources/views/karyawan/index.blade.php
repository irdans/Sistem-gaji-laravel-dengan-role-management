@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/table-style.css') }}">
<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-people-fill me-2"></i>Daftar Karyawan</h2>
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
        {{-- Tombol Tambah hanya untuk Admin --}}
        @role('admin')
        <div class="row mb-3">
            <div class="col-md-12">
                <a href="{{ route('karyawan.create') }}" class="btn btn-add">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Karyawan
                </a>
            </div>
        </div>
        @endrole
        
        <form method="GET" action="{{ route('karyawan.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="form-control" placeholder="Cari nama karyawan...">
            </div>
            <div class="col-md-3">
                <select name="id_jabatan" class="form-select">
                    <option value="">-- Semua Jabatan --</option>
                    @foreach($jabatan as $j)
                        <option value="{{ $j->id_jabatan }}" {{ request('id_jabatan') == $j->id_jabatan ? 'selected' : '' }}>
                            {{ ucfirst($j->posisi) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="id_rating" class="form-select">
                    <option value="">-- Semua Rating --</option>
                    @foreach($rating as $r)
                        <option value="{{ $r->id_rating }}" {{ request('id_rating') == $r->id_rating ? 'selected' : '' }}>
                            {{ $r->rating }} ({{ $r->persentase_bonus * 100 }}%)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-filter w-100">
                    <i class="bi bi-funnel-fill me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    {{-- Tabel data --}}
    <div class="card table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-2"></i>Data Karyawan</span>
            <span class="badge-count">{{ $karyawan->total() }} Total</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th width="50" class="text-center">No</th>
                            <th>Nama</th>
                            <th>Posisi</th>
                            <th>Rating</th>
                            <th>Divisi</th>
                            <th>Alamat</th>
                            <th width="60">Umur</th>
                            <th width="80">Jenkel</th>
                            <th>Status</th>
                            {{-- Kolom Aksi hanya untuk Admin --}}
                            @role('admin')
                            <th width="180" class="text-center">Aksi</th>
                            @endrole
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($karyawan as $k)
                            <tr>
                                <td class="text-center fw-bold text-muted">
                                    {{ $loop->iteration + ($karyawan->currentPage() - 1) * $karyawan->perPage() }}
                                </td>
                                <td class="fw-semibold">
                                    {{ ucfirst($k->nama) }}
                                    {{-- Badge jika sudah punya akun user --}}
                                    @if($k->id_user)
                                        <span class="badge bg-success ms-2" style="font-size: 0.7rem;" title="Sudah punya akun user">
                                            <i class="bi bi-person-check"></i>
                                        </span>
                                    @endif
                                </td>
                                <td>{{ ucfirst($k->jabatan->posisi) }}</td>
                                <td>{{ $k->rating->rating }} ({{ $k->rating->persentase_bonus * 100 }}%)</td>
                                <td>
                                    @if($k->divisi)
                                        <span class="badge bg-info">{{ $k->divisi }}</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>{{ $k->alamat }}</td>
                                <td>{{ $k->umur }}</td>
                                <td>{{ $k->jenkel }}</td>
                                <td>{{ $k->status }}</td>
                                
                                {{-- Tombol Edit & Delete hanya untuk Admin --}}
                                @role('admin')
                                <td class="text-center">
                                    <a href="{{ route('karyawan.edit', $k->id_karyawan) }}" 
                                        class="btn btn-edit btn-sm me-1"
                                        title="Edit">
                                        <i class="bi bi-pencil me-1"></i>
                                    </a>
                                    <form action="{{ route('karyawan.destroy', $k->id_karyawan) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete btn-sm" 
                                        onclick="return confirm('Yakin hapus data ini?')"
                                        title="Hapus">
                                            <i class="bi bi-trash me-1"></i>
                                        </button>
                                    </form>
                                </td>
                                @endrole
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->hasRole('admin') ? '10' : '9' }}" class="text-center py-5">
                                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-3 mb-0">Tidak ada data karyawan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($karyawan->hasPages())
            <div class="d-flex justify-content-center py-3 px-3 border-top">
                {{ $karyawan->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- Info untuk Manager & Karyawan --}}
    @role('manager|karyawan')
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Informasi:</strong> Anda hanya dapat melihat data karyawan. Untuk menambah/mengedit data, silakan hubungi admin.
    </div>
    @endrole
</div>
@endsection