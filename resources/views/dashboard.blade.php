@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
    }

    .welcome-box {
        border: 3px solid #2a5298;
        border-radius: 20px;
        background: white;
        padding: 2.5rem;
        height: 100%;
        box-shadow: 0 4px 15px rgba(42, 82, 152, 0.1);
        transition: all 0.3s ease;
    }

    .welcome-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(42, 82, 152, 0.2);
    }

    .welcome-box h2 {
        color: #1e3c72;
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 1rem;
    }

    .welcome-box p {
        color: #666;
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 0;
    }

    .profile-box {
        border: 3px solid #2a5298;
        border-radius: 20px;
        background: white;
        padding: 2.5rem;
        height: 100%;
        box-shadow: 0 4px 15px rgba(42, 82, 152, 0.1);
        transition: all 0.3s ease;
    }

    .profile-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(42, 82, 152, 0.2);
    }

    .profile-img {
        width: 90px;
        height: 90px;
        border: 3px solid #2a5298;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .profile-box h5 {
        color: #1e3c72;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .profile-box .text-muted {
        font-size: 0.9rem;
    }

    .btn-update-profile {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.6rem 1.5rem;
        border-radius: 25px;
        transition: all 0.3s;
    }

    .btn-update-profile:hover {
        background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(30, 60, 114, 0.3);
        color: white;
    }

    .table-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .table-card .card-header {
         background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border: none;
        padding: 1.2rem 1.5rem;
        font-weight: 600;
    }

    .table-modern {
        margin-bottom: 0;
    }

    .table-modern thead th {
        background: #f8f9fa;
        color: #2c3e50;
        font-weight: 600;
        border: none;
        padding: 1rem;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    .table-modern tbody tr {
        transition: all 0.2s;
        border-bottom: 1px solid #f0f0f0;
    }

    .table-modern tbody tr:hover {
        background: #f8f9fa;
        transform: scale(1.01);
    }

    .table-modern tbody td {
        padding: 1rem;
        vertical-align: middle;
    }

    .badge-status {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.85rem;
    }

    @media (max-width: 768px) {
        .welcome-box, .profile-box {
            margin-bottom: 1.5rem;
        }
        .welcome-box h2 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="container mt-4">
    {{-- Welcome & Profile Boxes (2 kotak bersebelahan) --}}
    <div class="row g-4 mb-4">
        {{-- Welcome Box (Kiri) --}}
        <div class="col-md-6">
            <div class="welcome-box">
                <h2>👋 Selamat Datang!</h2>
                <p>Kelola sistem manajemen gaji dengan mudah dan efisien. Semua data karyawan dan penggajian tersedia dalam satu platform.</p>
            </div>
        </div>

        @role('karyawan')
        {{-- Profile Box (Kanan) --}}
        <div class="col-md-6">
            <div class="profile-box">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        @if(Auth::user()->foto_profil)
                            <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" 
                                 class="rounded-circle profile-img" alt="Profile">
                        @else
                            <div class="rounded-circle profile-img d-inline-flex align-items-center justify-content-center text-white" 
                                 style="font-size: 2rem; font-weight: bold; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <h5>{{ Auth::user()->name }}</h5>
                        <p class="text-muted mb-3">
                            <i class="bi bi-envelope-fill me-2"></i>{{ Auth::user()->email }}
                        </p>
                        <a href="{{ route('profile.edit') }}" class="btn btn-update-profile btn-sm">
                            <i class="bi bi-pencil-square me-2"></i>Update Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endrole

    {{-- Table Karyawan --}}
    <div class="card table-card">
        <div class="card-header text-white d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-2"></i>Daftar Karyawan</span>
            <span class="badge bg-white text-dark">{{ $karyawan->total() }} Total</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th width="60" class="text-center">No</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Divisi</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($karyawan as $k)
                            <tr>
                                <td class="text-center fw-bold text-muted">
                                    {{ $loop->iteration + ($karyawan->currentPage() - 1) * $karyawan->perPage() }}
                                </td>
                                <td>{{ $k->nama }}</td>
                                <td>{{ $k->jabatan->posisi }}</td>
                                <td>{{ $k->divisi }}</td>
                                <td>{{ $k->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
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
                {{ $karyawan->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection