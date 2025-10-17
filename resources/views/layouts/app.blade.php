<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BKK Dashboard</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


    {{-- Custom CSS --}}
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        .navbar-nav .nav-link {
            font-weight: 500;
            margin-left: 15px;
        }
        footer {
            background-color: #0d6efd;
            color: white;
        }
        footer a {
            color: white;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/Logo.png') }}" alt="Logo SMKN 1 Bantul">
                <span class="fw-bold">SMKN 1 BANTUL</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Profile Sekolah</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Informasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Program Keahlian</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Lainnya</a></li>
                </ul>
                {{-- Dropdown Profile --}}
<ul class="navbar-nav ms-3">
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            @php
                $user = Auth::user();
            @endphp

            {{-- Hanya tampilkan foto jika role = company --}}
            @if($user->role === 'company')
                <img src="{{ $user->company_logo ? asset('storage/' . $user->company_logo) : asset('images/default-user.png') }}"
                    alt="Logo"
                    class="rounded-circle me-2"
                    width="32" height="32">
                <span>{{ $user->company_name }}</span>
            @else
                {{-- Untuk siswa/alumni, hanya tampilkan nama tanpa foto --}}
                <span class="fw-semibold">{{ $user->name }}</span>
            @endif
        </a>


        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
            {{-- Arahkan ke profil sesuai role --}}
            @if($user->role === 'company')
                <li><a class="dropdown-item" href="{{ route('profile.show') }}">Profile</a></li>
            @elseif($user->role === 'student')
                <li><a class="dropdown-item" href="{{ route('profile.student') }}">Profile</a></li>
            @endif

            <li><hr class="dropdown-divider"></li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">Logout</button>
                </form>
            </li>
        </ul>
    </li>
</ul>

            </div>
        </div>
    </nav>

    {{-- Konten --}}
    <main class="py-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="pt-5 pb-4 mt-5">
        <div class="container d-flex justify-content-between flex-wrap">
            {{-- Info sekolah --}}
            <div class="mb-3">
                <div style="width: 1000px;">
                    <img src="{{ asset('images/hostinger.png') }}" alt="jagoan hostinger" style="width: 100%; height: auto;">
                    <span class="fw-bold" style="font-size: 0.8rem;">Jagoan Hostinger</span>
                </div>
                <h5 class="fw-bold">SMKN 1 BANTUL</h5>
                <p class="mb-1">Jl. Parangtritis No.KM.11, Dukuh, Sabdodadi, Kec. Bantul,<br>
                    Kab. Bantul, DIY 55715</p>
                <p class="mb-1">Telp: +62 274 367 156</p>
                <div class="d-flex gap-3 mt-2">
                    <a href="https://youtube.com/@officialsmkn1bantul?si=F1EbZCyiEIIWJZ1r" target="_blank"><i class="bi bi-youtube fs-4"></i></a>
                    <a href="https://www.instagram.com/smkn1bantul?igsh=MXNhbm4wbnNpbGZtbw==" target="_blank"><i class="bi bi-instagram fs-4"></i></a>
                    <a href="https://vm.tiktok.com/ZSHnrm8mSuWNb-gDIqh/" target="_blank"><i class="bi bi-tiktok fs-4"></i></a>
                </div>
            </div>

            {{-- Navigasi singkat --}}
            <div class="mb-3">
                <h6 class="fw-bold">Navigasi Singkat</h6>
                <ul class="list-unstyled">
                    <li><a href="#">Sejarah</a></li>
                    <li><a href="#">Sarana Prasarana</a></li>
                    <li><a href="#">Visi & Misi</a></li>
                    <li><a href="#">Struktur Organisasi</a></li>
                    <li><a href="#">Teaching Factory</a></li>
                </ul>
            </div>

            <!-- Lokasi (Maps Kotak) -->
            <div>
                <h5 class="text-lg font-bold mb-3"></h5>
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.301275343901!2d110.332800!3d-7.918210!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a5699d6d9c3d9%3A0x94b9a21b0b52e6d0!2sSMKN%201%20Bantul!5e0!3m2!1sid!2sid!4v1694598049321"
                    width="250" height="200"
                    style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </div>
        </div>
        <div class="text-center mt-3">
            <small>© 2025 SMKN 1 Bantul - Bursa Kerja Khusus</small>
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@if(session('cache_info'))
    @php $cacheInfo = session('cache_info'); @endphp
    <div class="alert alert-{{ $cacheInfo['type'] }} alert-dismissible fade show" role="alert">
        <strong>💡 Info Cache:</strong> {{ $cacheInfo['message'] }}
        @if(isset($cacheInfo['duration']))
            <br><small>Durasi cache: <strong>{{ $cacheInfo['duration'] }}</strong></small>
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('cache_bust'))
    @php $cacheBust = session('cache_bust'); @endphp
    <div class="alert alert-{{ $cacheBust['type'] }} alert-dismissible fade show" role="alert">
        <strong>⚡ Aksi Cache:</strong> {{ $cacheBust['message'] }}
        @if(isset($cacheBust['action']))
            <br><small>Tindakan: <strong>{{ $cacheBust['action'] }}</strong></small>
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>✅ Sukses!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('performance_info') && app()->environment('local'))
<div class="alert alert-info alert-dismissible fade show mb-0" role="alert" style="font-size: 0.9rem;">
    <strong>🚀 Performance:</strong> {{ session('performance_info') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
[file content end]

</html>
