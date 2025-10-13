@extends('layouts.app')

@section('content')

<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <h2><i class="bi bi-plus-circle-fill me-2"></i>Tambah Jabatan Baru</h2>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        <form action="{{ route('jabatan.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-briefcase-fill form-icon"></i>Posisi Jabatan
                </label>
                <input type="text" name="posisi" class="form-control" 
                       placeholder="Contoh: Manager, Staff, Supervisor" required>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-cash form-icon"></i>Gaji Pokok
                </label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="gaji_pokok" class="form-control" 
                           placeholder="Masukkan gaji pokok" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-wallet2 form-icon"></i>Tunjangan
                </label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="tunjangan" class="form-control" 
                           placeholder="Masukkan tunjangan" required>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-2"></i>Simpan Data
                </button>
                <a href="{{ route('jabatan.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection