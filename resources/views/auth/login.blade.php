@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
    }

    .login-container {
        display: flex;
        min-height: 100vh;
        margin: -15px -15px 0 -15px !important;
        padding: 0;
    }

    /* BAGIAN KIRI */
    .login-left {
        flex: 1;
       background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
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

    .login-left::after {
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
         background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    }

    .login-left-content {
        position: relative;
        z-index: 2;
        max-width: 450px;
    }

    .login-left h1 {
        font-weight: 800;
        font-size: 42px;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .login-left p {
        font-size: 18px;
        font-weight: 300;
        line-height: 1.5;
    }

    /* BAGIAN KANAN */
    .login-right {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f9fafb;
        padding: 40px;
    }

    .login-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 400px;
        padding: 40px 35px;
        text-align: center;
    }

    .login-card img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 10px;
    }

    .login-card h3 {
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
        font-size: 20px;
    }

    .login-card p.instansi {
        font-size: 13px;
        color: #555;
        margin-bottom: 25px;
    }

    .btn-login {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        border: none;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-login:hover {
        background-color: #003c9e;
    }

    .register-link {
        display: block;
        margin-top: 15px;
        color: #555;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .register-link:hover {
        color: #007bff;
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .login-container {
            flex-direction: column;
        }
        .login-left {
            height: 300px;
            padding: 40px;
        }
        .login-left h1 {
            font-size: 32px;
        }
        .login-right {
            padding: 20px;
        }
    }
</style>

<div class="login-container">
    <!-- BAGIAN KIRI -->
    <div class="login-left">
        <div class="login-left-content">
            <h1>Sistem Manajemen<br>Gaji</h1>
            <p>Mempermudah dan mempercepat perusahaan dalam mengelola gaji karyawan.</p>
        </div>
    </div>

    <!-- BAGIAN KANAN -->
    <div class="login-right">
        <div class="login-card">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <h3>Sistem Manajemen Gaji</h3>
            <p class="instansi">Silahkan login atau daftar jika belum punya akun</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3 text-start">
                    <label for="email" class="form-label">Username</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required autofocus>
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

                <button type="submit" class="btn btn-login w-100 mt-2">Masuk</button>

                <a href="{{ route('register') }}" class="register-link">Belum punya akun? Daftar di sini</a>
            </form>
        </div>
    </div>
</div>
@endsection
