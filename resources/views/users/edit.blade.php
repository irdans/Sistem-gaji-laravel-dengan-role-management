@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/table-style.css') }}">

<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <h2><i class="bi bi-person-lines-fill me-2"></i>Edit User</h2>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Error Validation --}}
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-4">
                <label for="name" class="form-label">
                    <i class="bi bi-person-fill form-icon"></i> Nama
                </label>
                <input type="text" name="name" id="name"
                       value="{{ old('name', $user->name) }}"
                       class="form-control" required>
                @error('name') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">
                    <i class="bi bi-envelope-fill form-icon"></i> Email
                </label>
                <input type="email" name="email" id="email"
                       value="{{ old('email', $user->email) }}"
                       class="form-control" required>
                @error('email') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">
                    <i class="bi bi-lock-fill form-icon"></i> Password Baru
                </label>
                <input type="password" name="password" id="password"
                       class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                @error('password') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">
                    <i class="bi bi-lock form-icon"></i> Konfirmasi Password Baru
                </label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="form-control">
            </div>

            <div class="mb-4">
                <label for="role" class="form-label">
                    <i class="bi bi-person-badge-fill form-icon"></i> Role
                </label>
                <select name="role" id="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" 
                            {{ old('role', $user->roles->first()->name ?? '') == $role->name ? 'selected' : '' }}>
                            {{ ucfirst($role->display_name ?? $role->name) }}
                        </option>
                    @endforeach
                </select>
                @error('role') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-4">
                <label for="id_karyawan" class="form-label">
                    <i class="bi bi-people-fill form-icon"></i> Hubungkan dengan Karyawan (Opsional)
                </label>
                <select name="id_karyawan" id="id_karyawan" class="form-select">
                    <option value="">-- Tidak dihubungkan --</option>
                    @foreach($karyawans as $k)
                        <option value="{{ $k->id_karyawan }}" 
                            {{ old('id_karyawan', $user->karyawan->id_karyawan ?? '') == $k->id_karyawan ? 'selected' : '' }}>
                            {{ $k->nama }} - {{ $k->jabatan->nama_jabatan ?? 'Tanpa Jabatan' }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> Satu karyawan hanya bisa punya satu akun.
                </small>
                @error('id_karyawan') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-2"></i>Update Data
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
