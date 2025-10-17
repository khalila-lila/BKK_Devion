@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Dashboard Siswa</h2>

    {{-- Pencarian & Filter --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('dashboard.siswa') }}">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari lowongan..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter Tipe (LOWONGAN & PKL) --}}
    <h5 class="fw-bold mb-3">Filter Berdasarkan Tipe</h5>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('siswa.jobs.index') }}"
           class="btn btn-sm {{ !request('job_type') ? 'btn-primary' : 'btn-outline-secondary' }}">
           Semua Tipe
        </a>
        <a href="{{ route('siswa.jobs.index', ['job_type' => 'kerja', 'search' => request('search')]) }}"
           class="btn btn-sm {{ request('job_type') == 'kerja' ? 'btn-primary' : 'btn-outline-primary' }}">
           Kerja
        </a>
        <a href="{{ route('siswa.jobs.index', ['job_type' => 'pkl', 'search' => request('search')]) }}"
           class="btn btn-sm {{ request('job_type') == 'pkl' ? 'btn-primary' : 'btn-outline-primary' }}">
           PKL
        </a>
    </div>

    {{-- Filter Jurusan --}}
    <h5 class="fw-bold mb-3">Filter Berdasarkan Jurusan</h5>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('dashboard.siswa') }}"
           class="btn btn-sm {{ request('major_id') ? 'btn-outline-secondary' : 'btn-primary' }}">
           Semua Jurusan
        </a>

        @foreach($majors as $major)
            <a href="{{ route('dashboard.siswa', ['major_id' => $major->id, 'search' => request('search')]) }}"
               class="btn btn-sm {{ request('major_id') == $major->id ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $major->name }}
            </a>
        @endforeach
    </div>

    {{-- Daftar Lowongan --}}
    <div class="row g-4">
        @forelse($jobs as $job)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm p-3 rounded-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $job->user->company_logo ? asset('storage/' . $job->user->company_logo) : asset('images/default-logo.png') }}"
                             class="rounded-circle border me-3" width="50" height="50" alt="Logo Perusahaan">
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $job->user->company_name ?? 'Perusahaan' }}</h6>
                            <small class="text-muted">{{ $job->user->address ?? 'Alamat tidak tersedia' }}</small>
                        </div>
                    </div>

                    <h5 class="text-primary fw-semibold">{{ $job->title }}</h5>
                    <p class="text-muted small mb-2">{{ Str::limit($job->description, 100) }}</p>

                    <ul class="list-unstyled small text-secondary mb-3">
                        <li>📌 {{ $job->address }}</li>
                        <li>⏰ Mulai: {{ \Carbon\Carbon::parse($job->start_date)->format('d M Y') }}</li>
                        <li>⏰ Berakhir: {{ \Carbon\Carbon::parse($job->end_date)->format('d M Y') }}</li>
                        <li>🎓 {{ $job->major->name }}</li>
                        <li>📝 {{ $job->job_type }}</li>
                    </ul>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <a href="{{ route('siswa.jobs.show', $job->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        <button onclick="window.location='{{ route('apply.form') }}'" class="btn btn-sm btn-primary">
                            Apply
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada lowongan tersedia.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($jobs->count())
        <div class="d-flex justify-content-center mt-4">
            {{ $jobs->withQueryString()->links() }}
        </div>
    @endif
</div>

<script>
function applyJob(jobId) {
    alert('Fitur apply akan diimplementasikan oleh teman Anda. Job ID: ' + jobId);
}
</script>
@endsection
