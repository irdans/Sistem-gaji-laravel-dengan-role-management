@extends('layouts.app')

@section('content')
<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <h2><i class="bi bi-pencil-square me-2"></i>Edit Data Karyawan</h2>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        <form action="{{ route('karyawan.update', $karyawan->id_karyawan) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="form-label"><i class="bi bi-person-fill form-icon"></i>Nama</label>
                <input type="text" name="nama" value="{{ $karyawan->nama }}" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-briefcase-fill form-icon"></i>Jabatan</label>
                <select name="id_jabatan" class="form-control" required>
                    @foreach($jabatan as $j)
                        <option value="{{ $j->id_jabatan }}" {{ $karyawan->id_jabatan == $j->id_jabatan ? 'selected' : '' }}>
                            {{ ucfirst($j->posisi) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-star-fill form-icon"></i>Rating</label>
                <select name="id_rating" class="form-control" required>
                    @foreach($rating as $r)
                        <option value="{{ $r->id_rating }}" {{ $karyawan->id_rating == $r->id_rating ? 'selected' : '' }}>
                            {{ $r->rating }} ({{ $r->persentase_bonus * 100 }}%)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-diagram-3-fill form-icon"></i>Divisi</label>
                <input type="text" name="divisi" value="{{ $karyawan->divisi }}" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-geo-alt-fill form-icon"></i>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required>{{ $karyawan->alamat }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-calendar2-date-fill form-icon"></i>Umur</label>
                <input type="number" name="umur" value="{{ $karyawan->umur }}" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-gender-ambiguous form-icon"></i>Jenis Kelamin</label>
                <select name="jenkel" class="form-control" required>
                    <option value="Laki-laki" {{ $karyawan->jenkel == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $karyawan->jenkel == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-person-badge-fill form-icon"></i>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Tetap" {{ $karyawan->status == 'Tetap' ? 'selected' : '' }}>Tetap</option>
                    <option value="Kontrak" {{ $karyawan->status == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                </select>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-2"></i>Update Data
                </button>
                <a href="{{ route('karyawan.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
