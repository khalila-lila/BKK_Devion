@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 p-4" style="max-width: 850px; margin: auto; background-color: #f8faff;">

        {{-- Header dengan Tombol Kembali --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            {{-- ✅ KEMBALI KE DASHBOARD COMPANY --}}
<a href="{{ route('jobs.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Kembali
</a>
            <div class="text-center flex-grow-1">
                <h3 class="fw-bold text-primary mb-1">
                    <i class="bi bi-person-circle me-2"></i> Profil Perusahaan
                </h3>
                <p class="text-secondary small">Kelola informasi perusahaan dan ubah password akun Anda</p>
            </div>
            <div style="width: 100px;"></div> {{-- Spacer untuk balance --}}
        </div>

        {{-- Foto Profil --}}
        <div class="text-center mb-4">
            <form id="photoForm" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="position-relative d-inline-block">
                    <img src="{{ $user->company_logo ? asset('storage/' . $user->company_logo) : asset('images/default-profile.png') }}"
                        alt="Logo"
                        class="rounded-circle border border-3 border-primary shadow"
                        style="width: 140px; height: 140px; object-fit: cover; cursor: pointer;"
                        id="profileImage"
                        onclick="document.getElementById('photoInput').click();">
                    <div class="position-absolute bottom-0 end-0 translate-middle p-1 bg-white border border-primary rounded-circle shadow-sm"
                        style="cursor: pointer;"
                        onclick="document.getElementById('photoInput').click();">
                        <i class="bi bi-camera-fill text-primary"></i>
                    </div>
                </div>
                <input type="file" id="photoInput" name="company_logo" accept="image/*" style="display:none;" onchange="document.getElementById('photoForm').submit();">
            </form>

            <div class="mt-2">
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3"
                        onclick="document.getElementById('photoInput').click();">
                    <i class="bi bi-upload me-1"></i> Ganti Foto
                </button>
            </div>
        </div>

        {{-- Biodata Perusahaan --}}
        <div class="bg-white p-4 rounded-4 shadow-sm border border-light mb-4">
            <h5 class="fw-semibold text-primary mb-3">
                <i class="bi bi-building me-2"></i> Informasi Perusahaan
            </h5>
            <div class="row">
                <div class="col-md-6 mb-2">
                    <span class="text-secondary d-block small">Nama Perusahaan</span>
                    <span class="fw-semibold text-dark">{{ $user->company_name }}</span>
                </div>
                <div class="col-md-6 mb-2">
                    <span class="text-secondary d-block small">Bidang Usaha</span>
                    <span class="fw-semibold text-dark">{{ $user->business_field }}</span>
                </div>
                <div class="col-md-6 mb-2">
                    <span class="text-secondary d-block small">Telepon</span>
                    <span class="fw-semibold text-dark">{{ $user->telephone }}</span>
                </div>
                <div class="col-md-6 mb-2">
                    <span class="text-secondary d-block small">Email</span>
                    <span class="fw-semibold text-dark">{{ $user->email }}</span>
                </div>
                <div class="col-md-12">
                    <span class="text-secondary d-block small">Alamat</span>
                    <span class="fw-semibold text-dark">{{ $user->address ?? '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Ubah Password --}}
        <div class="bg-white p-4 rounded-4 shadow-sm border border-light">
            <h5 class="fw-semibold text-primary mb-3">
                <i class="bi bi-key-fill me-2"></i> Ubah Password
            </h5>

            {{-- Popup Notification (Toast) --}}
            @if(session('success'))
            <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 2000;">
                <div id="successToast" class="toast align-items-center text-white bg-primary border-0 shadow-sm show" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body fw-semibold">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 2000;">
                <div id="errorToast" class="toast align-items-center text-white bg-danger border-0 shadow-sm show" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body fw-semibold">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
            @endif

            <form action="{{ route('profile.updatePassword') }}" method="POST" class="mt-3">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="old_password" class="form-label fw-semibold">Password Lama</label>
                    <input type="password" name="old_password" id="old_password" class="form-control shadow-sm border-primary" placeholder="Masukkan password lama" required>
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label fw-semibold">Password Baru</label>
                    <input type="password" name="new_password" id="new_password" class="form-control shadow-sm border-primary" placeholder="Masukkan password baru" required>
                </div>

                <div class="mb-4">
                    <label for="new_password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control shadow-sm border-primary" placeholder="Ketik ulang password baru" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 shadow-sm fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- ✅ Popup Notification (Auto Hide Toast) --}}
@if(session('success'))
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 2000;">
    <div id="successToast" class="toast align-items-center text-white bg-primary border-0 shadow-sm show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-semibold">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toastEl = document.getElementById('successToast');
        if (toastEl) {
            setTimeout(() => {
                const bsToast = new bootstrap.Toast(toastEl);
                bsToast.hide();
            }, 3000); // Hilang otomatis dalam 3 detik
        }
    });
</script>
