@extends('layouts.app')

@section('content')
<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <h2><i class="bi bi-person-plus-fill me-2"></i>Tambah Karyawan Baru</h2>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        <form action="{{ route('karyawan.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-person-fill form-icon"></i>Nama</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama karyawan" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-briefcase-fill form-icon"></i>Jabatan</label>
                <select name="id_jabatan" class="form-control" required>
                    <option value="">-- Pilih Jabatan --</option>
                    @foreach($jabatan as $j)
                        <option value="{{ $j->id_jabatan }}">{{ ucfirst($j->posisi) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-star-fill form-icon"></i>Rating</label>
                <select name="id_rating" class="form-control" required>
                    <option value="">-- Pilih Rating --</option>
                    @foreach($rating as $r)
                        <option value="{{ $r->id_rating }}">{{ $r->rating }} ({{ $r->persentase_bonus * 100 }}%)</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-diagram-3-fill form-icon"></i>Divisi</label>
                <input type="text" name="divisi" class="form-control" placeholder="Masukkan divisi karyawan" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-geo-alt-fill form-icon"></i>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-calendar2-date-fill form-icon"></i>Umur</label>
                <input type="number" name="umur" class="form-control" placeholder="Masukkan umur" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-gender-ambiguous form-icon"></i>Jenis Kelamin</label>
                <select name="jenkel" class="form-control" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-person-badge-fill form-icon"></i>Status</label>
                <select name="status" class="form-control" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Tetap">Tetap</option>
                    <option value="Kontrak">Kontrak</option>
                </select>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-2"></i>Simpan Data
                </button>
                <a href="{{ route('karyawan.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
