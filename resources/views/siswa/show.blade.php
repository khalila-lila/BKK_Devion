@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">{{ $job->title }}</h2>

    <div class="card p-3">
        <div class="d-flex align-items-center mb-3">
            <img src="{{ $job->user->company_logo ? asset('storage/' . $job->user->company_logo) : asset('images/default-logo.png') }}"
                 alt="Logo Perusahaan" class="rounded-circle border me-3" width="60" height="60">
            <div>
                <h5>{{ $job->user->company_name ?? 'Perusahaan' }}</h5>
                <small>{{ $job->user->address ?? 'Alamat tidak tersedia' }}</small>
            </div>
        </div>

        <p><strong>Deskripsi:</strong><br>{{ $job->description }}</p>
        <p><strong>Alamat Pekerjaan:</strong> {{ $job->address }}</p>
        <p><strong>Kategori Jurusan:</strong> {{ $job->major->name }}</p>
        <p><strong>Jenis Lowongan:</strong> {{ $job->job_type }}</p>
        <p><strong>Tanggal Mulai:</strong> {{ \Carbon\Carbon::parse($job->start_date)->format('d M Y') }}</p>
        <p><strong>Tanggal Berakhir:</strong> {{ \Carbon\Carbon::parse($job->end_date)->format('d M Y') }}</p>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('siswa.jobs.index') }}" class="btn btn-secondary">Kembali</a>
           {{-- ✅ BUTTON APPLY YANG BENAR --}}
    @auth
        @php
            $currentYear = date('Y');
            $isSiswa = auth()->user()->year_released > $currentYear;
            $isAlumni = auth()->user()->year_released <= $currentYear;
        @endphp

        @if(($isSiswa && $job->job_type === 'PKL') || ($isAlumni && $job->job_type === 'Kerja'))
            {{-- ✅ PAKAI LINK KE HALAMAN FORM --}}
            <a href="/siswa/apply?job_id={{ $job->id }}" class="btn btn-sm btn-success">
                 Apply {{ $job->job_type === 'PKL' ? 'PKL' : 'Kerja' }}
            </a>
        @else
            @if($isSiswa && $job->job_type === 'Kerja')
                <button class="btn btn-sm btn-secondary" disabled title="Hanya untuk Alumni">
                     Apply
                </button>
            @elseif($isAlumni && $job->job_type === 'PKL')
                <button class="btn btn-sm btn-secondary" disabled title="Hanya untuk Siswa">
                     Apply
                </button>
            @else
                <button class="btn btn-sm btn-secondary" disabled>
                     Apply
                </button>
            @endif
        @endif
    @else
        <a href="{{ route('login') }}" class="btn btn-sm btn-primary">
            🔐 Login untuk Apply
        </a>
    @endauth
        </div>
    </div>
</div>
@endsection
