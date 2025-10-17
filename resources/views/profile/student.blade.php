@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 p-4" style="max-width: 700px; margin:auto;">

        {{-- ✅ HEADER SEJAJAR: KEMBALI KIRI, JUDUL TENGAH --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            {{-- Button Kembali --}}
            <a href="{{ route('siswa.jobs.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>

            {{-- Judul di Tengah --}}
            <h4 class="text-primary fw-bold mb-0">Profil Siswa</h4>

            {{-- Spacer untuk balance (optional) --}}
            <div style="width: 100px;"></div>
        </div>

        {{-- Data Profil --}}
        <div class="px-3 mb-3">
            <div class="row mb-2">
                <div class="col-5 text-secondary fw-semibold">NIS</div>
                <div class="col-7">{{ $user->nis }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-5 text-secondary fw-semibold">Nama</div>
                <div class="col-7">{{ $user->name }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-5 text-secondary fw-semibold">Jurusan</div>
                <div class="col-7">{{ $user->major->name ?? '-' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-5 text-secondary fw-semibold">Tahun Masuk</div>
                <div class="col-7">{{ $user->year_entry }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-5 text-secondary fw-semibold">Tahun Keluar</div>
                <div class="col-7">{{ $user->year_released ?? '-' }}</div>
            </div>
        </div>

        <hr>

        {{-- Form Ubah Password --}}
        <div class="px-3">
            <h5 class="text-primary fw-semibold mb-3">Ubah Password</h5>

            <form action="{{ route('profile.student.updatePassword') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="old_password" class="form-label">Password Lama</label>
                    <input type="password" name="old_password" id="old_password" class="form-control border-primary" required>
                    @error('old_password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label">Password Baru</label>
                    <input type="password" name="new_password" id="new_password" class="form-control border-primary" required>
                </div>

                <div class="mb-3">
                    <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control border-primary" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">
                    Simpan Password Baru
                </button>

            </form>
        </div>
    </div>
</div>





{{-- Pop-up sukses --}}
@if(session('password_success'))
<div class="position-fixed top-0 start-50 translate-middle-x mt-3 alert alert-success shadow fade show"
     id="popupAlert"
     style="z-index: 9999; border-radius: 10px; animation: fadeInOut 3s forwards;">
    {{ session('password_success') }}
</div>

<style>
@keyframes fadeInOut {
    0% {opacity: 0; transform: translateY(-20px);}
    10%, 90% {opacity: 1; transform: translateY(0);}
    100% {opacity: 0; transform: translateY(-20px);}
}
</style>
<script>
    setTimeout(() => {
        const alert = document.getElementById('popupAlert');
        if (alert) alert.remove();
    }, 3000);
</script>
@endif
@endsection
