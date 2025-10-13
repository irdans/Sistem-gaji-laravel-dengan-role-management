@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
    }

    .register-container {
        display: flex;
        min-height: 100vh;
        margin: -25px -15px 0 -15px !important;
        padding: 0;
    }

    /* BAGIAN KIRI */
    .register-left {
        flex: 1;
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px;
        background-image: url('{{ asset('images/gaji.png') }}');
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .register-left::after {
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    }

    .register-left-content {
        position: relative;
        z-index: 2;
        max-width: 450px;
    }

    .register-left h1 {
        font-weight: 800;
        font-size: 42px;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .register-left p {
        font-size: 18px;
        font-weight: 300;
        line-height: 1.5;
    }

    /* BAGIAN KANAN */
    .register-right {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f9fafb;
        padding: 40px;
    }

    .register-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 420px;
        padding: 40px 35px;
        text-align: center;
    }

    .register-card img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 10px;
    }

    .register-card h3 {
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
        font-size: 20px;
    }

    .register-card p.instansi {
        font-size: 13px;
        color: #555;
        margin-bottom: 25px;
    }

    .btn-register {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        border: none;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-register:hover {
        background-color: #003c9e;
    }

    .login-link {
        display: block;
        margin-top: 15px;
        color: #555;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .login-link:hover {
        color: #007bff;
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .register-container {
            flex-direction: column;
        }
        .register-left {
            height: 300px;
            padding: 40px;
        }
        .register-left h1 {
            font-size: 32px;
        }
        .register-right {
            padding: 20px;
        }
        .register-card {
            width: 100%;
            max-width: 420px;
        }
    }
</style>

<div class="register-container">
    <!-- BAGIAN KIRI -->
    <div class="register-left">
        <div class="register-left-content">
            <h1>Sistem Manajemen<br>Gaji</h1>
            <p>Mempermudah dan mempercepat perusahaan dalam mengelola gaji karyawan.</p>
        </div>
    </div>

    <!-- BAGIAN KANAN -->
    <div class="register-right">
        <div class="register-card">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <h3>Sistem Informasi Karyawan</h3>
            <p class="instansi">Daftar untuk membuat akun baru</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3 text-start">
                    <label for="name" class="form-label">Nama</label>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                           name="name" value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 text-start">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 text-start">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                           name="password" required>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 text-start">
                    <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                    <input id="password-confirm" type="password" class="form-control"
                           name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-register w-100 mt-2">Daftar</button>

                <a href="{{ route('login') }}" class="login-link">Sudah punya akun? Masuk di sini</a>
            </form>
        </div>
    </div>
</div>
@endsection