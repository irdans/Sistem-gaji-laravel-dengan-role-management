<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistem Manajemen Gaji') }}</title>
    <link rel="stylesheet" href="{{ asset('css/form-style.css') }}">
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        .navbar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%) !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            padding: 0.8rem 0;
            border-bottom: 3px solid #FFD700;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #fff !important;
            transition: 0.3s;
        }

        .navbar-brand:hover {
            transform: translateY(-2px);
            color: #FFD700 !important;
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 12px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .navbar-nav-center {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .navbar-nav-center .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            padding: 0.5rem 1.2rem !important;
            margin: 0 0.3rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav-center .nav-link:hover {
            color: #fff !important;
            background: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }

        .navbar-nav-center .nav-link.active {
            color: #FFD700 !important;
            background: rgba(255,255,255,0.15);
            font-weight: 600;
        }

        .navbar-nav-center .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 6px;
            height: 6px;
            background: #FFD700;
            border-radius: 50%;
        }

        .navbar-nav .dropdown-toggle {
            color: #fff !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            background: rgba(255,255,255,0.1);
            border-radius: 25px;
            transition: 0.3s;
        }

        .navbar-nav .dropdown-toggle:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            border-radius: 10px;
            margin-top: 0.5rem;
        }

        .dropdown-item {
            padding: 0.6rem 1.2rem;
            transition: 0.2s;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: #fff;
        }

        @media (max-width: 992px) {
            .navbar-nav-center {
                position: static;
                transform: none;
            }
            
            .navbar-nav-center .nav-link.active::after {
                display: none;
            }
        }

        main.py-4 {
            padding-top: 0 !important;
        }
    </style>
</head>
<body>
    <div id="app">
        @auth
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm">
            <div class="container position-relative">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo">
                    Sistem Manajemen Gaji
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav navbar-nav-center mb-2 mb-lg-0">

                        @role('admin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}" 
                                   href="{{ route('karyawan.index') }}">Karyawan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('rating.*') ? 'active' : '' }}" 
                                   href="{{ route('rating.index') }}">Rating</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('jabatan.*') ? 'active' : '' }}" 
                                   href="{{ route('jabatan.index') }}">Jabatan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('gaji.*') ? 'active' : '' }}" 
                                   href="{{ route('gaji.index') }}">Gaji Karyawan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" 
                                   href="{{ route('users.index') }}">User</a>
                            </li>
                        @endrole

                        @role(['manager','karyawan'])
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}" 
                                   href="{{ route('karyawan.index') }}">Karyawan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('jabatan.*') ? 'active' : '' }}" 
                                   href="{{ route('jabatan.index') }}">Jabatan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('rating.*') ? 'active' : '' }}" 
                                   href="{{ route('rating.index') }}">Rating</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('daftar-gaji.*') ? 'active' : '' }}" 
                                   href="{{ route('daftar-gaji.index') }}">Daftar Gaji</a>
                            </li>
                        @endrole

                        @role('manager')
                        <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('gaji.*') ? 'active' : '' }}" 
                                   href="{{ route('gaji.index') }}">Gaji Karyawan</a>
                            </li>
                            @endrole
                    </ul>

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#"
                               role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                </a>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        @endauth

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <a href="#" id="scrollTopBtn" class="scroll-top-btn">
        <img src="{{ asset('images/up-arrow.png') }}" alt="Scroll to Top">
    </a>
</body>
</html>