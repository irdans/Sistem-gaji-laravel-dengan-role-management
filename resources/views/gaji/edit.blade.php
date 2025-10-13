@extends('layouts.app')

@section('content')
<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <h2><i class="bi bi-cash-stack me-2"></i>Edit Data Gaji</h2>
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

        <form action="{{ route('gaji.update', $gaji->id_gaji) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-person-fill form-icon"></i>Nama Karyawan</label>
                <select name="id_karyawan" class="form-control" required>
                    @foreach($karyawan as $k)
                        <option value="{{ $k->id_karyawan }}" {{ $gaji->id_karyawan == $k->id_karyawan ? 'selected' : '' }}>
                            {{ $k->nama }} - {{ $k->jabatan->posisi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-clock-history form-icon"></i>Tarif Lembur</label>
                <select name="id_lembur" class="form-control" required>
                    @foreach($lembur as $l)
                        <option value="{{ $l->id_lembur }}" {{ $gaji->id_lembur == $l->id_lembur ? 'selected' : '' }}>
                            Rp {{ number_format($l->tarif, 0, ',', '.') }} / jam
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-calendar3 form-icon"></i>Periode</label>
                <input type="month" name="periode" class="form-control" value="{{ $gaji->periode }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-hourglass-split form-icon"></i>Lama Lembur (jam)</label>
                <input type="number" name="lama_lembur" class="form-control" value="{{ $gaji->lama_lembur }}" placeholder="Masukkan jumlah jam lembur">
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-2"></i>Update Data
                </button>
                <a href="{{ route('gaji.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
