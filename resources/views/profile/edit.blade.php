@extends('layouts.app')

@section('content')
<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <h2><i class="bi bi-person-circle me-2"></i>Update Profile</h2>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-person-fill form-icon"></i>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-lock-fill form-icon"></i>Password Baru (opsional)</label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-shield-lock-fill form-icon"></i>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-image-fill form-icon"></i>Foto Profil</label><br>
                @if($user->foto_profil)
                    <img src="{{ asset('storage/' . $user->foto_profil) }}" width="80" height="80" class="rounded-circle shadow mb-3">
                @else
                    <img src="{{ asset('images/default-avatar.svg') }}" width="80" height="80" class="rounded-circle shadow mb-3">
                @endif
                <input type="file" name="foto_profil" class="form-control mt-2">
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                </button>
                <a href="{{ route('dashboard') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
