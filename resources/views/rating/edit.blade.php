@extends('layouts.app')

@section('content')

<div class="container mt-4">
    {{-- Header --}}
    <div class="page-header">
        <h2><i class="bi bi-pencil-square me-2"></i>Edit Rating</h2>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        <form action="{{ route('rating.update', $rating->id_rating) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-star-fill form-icon"></i>Rating
                </label>
                <input type="number" name="rating" value="{{ $rating->rating }}" class="form-control" required>
                @error('rating') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-percent form-icon"></i>Persentase Bonus (%)
                </label>
                <input type="number" name="persentase_bonus" value="{{ $rating->persentase_bonus }}" step="0.01" class="form-control" required>
                <small class="text-muted">Contoh: 0.1 = 10%, 0.2 = 20%</small>
                @error('persentase_bonus') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-2"></i>Update Data
                </button>
                <a href="{{ route('rating.index') }}" class="btn btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
