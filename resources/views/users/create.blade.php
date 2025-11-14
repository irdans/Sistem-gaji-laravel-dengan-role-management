@extends('layouts.app')

@section('content')

<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <h2><i class="bi bi-person-plus-fill me-2"></i>Tambah User</h2>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        {{-- Tampilkan error jika ada --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-person form-icon"></i>Nama
                </label>
                <input type="text" name="name" value="{{ old('name') }}" 
                       class="form-control @error('name') is-invalid @enderror" required>
                @error('name') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-envelope form-icon"></i>Email
                </label>
                <input type="email" name="email" value="{{ old('email') }}" 
                       class="form-control @error('email') is-invalid @enderror" required>
                @error('email') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-lock form-icon"></i>Password
                </label>
                <input type="password" name="password" 
                       class="form-control @error('password') is-invalid @enderror" required>
                <small class="text-muted">Minimal 6 karakter</small>
                @error('password') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-shield-lock form-icon"></i>Konfirmasi Password
                </label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-person-badge form-icon"></i>Role
                </label>
                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="">-- Pilih Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                            {{ ucfirst($role->display_name ?? $role->name) }}
                        </option>
                    @endforeach
                </select>
                @error('role') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-diagram-3 form-icon"></i>Hubungkan dengan Karyawan (Opsional)
                </label>
                <select name="id_karyawan" class="form-select @error('id_karyawan') is-invalid @enderror">
                    <option value="">-- Tidak dihubungkan --</option>
                    @foreach($karyawans as $k)
                        <option value="{{ $k->id_karyawan }}" {{ old('id_karyawan') == $k->id_karyawan ? 'selected' : '' }}>
                            {{ $k->nama }} - {{ $k->jabatan->posisi ?? 'Tanpa Jabatan' }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> Hanya menampilkan karyawan yang belum memiliki akun.
                </small>
                @error('id_karyawan') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-save me-2"></i>Simpan Data
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
