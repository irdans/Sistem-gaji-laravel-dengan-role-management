@extends('layouts.app')

@section('content')

<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <h2><i class="bi bi-pencil-square me-2"></i>Edit Jabatan</h2>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        <form action="{{ route('jabatan.update', $jabatan->id_jabatan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-briefcase-fill form-icon"></i>Posisi Jabatan
                </label>
                <input type="text" name="posisi" value="{{ $jabatan->posisi }}" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-cash form-icon"></i>Gaji Pokok
                </label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="gaji_pokok" value="{{ $jabatan->gaji_pokok }}" class="form-control" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-wallet2 form-icon"></i>Tunjangan
                </label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="tunjangan" value="{{ $jabatan->tunjangan }}" class="form-control" required>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-2"></i>Update Data
                </button>
                <a href="{{ route('jabatan.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
