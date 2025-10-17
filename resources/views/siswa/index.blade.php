@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Lowongan Tersedia</h2>

    {{-- Pencarian & Filter --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('siswa.jobs.index') }}">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari lowongan..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter Tipe (PKL & Kerja) --}}
    <h5 class="fw-bold mb-3">Filter Berdasarkan Tipe</h5>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="?"
           class="btn btn-sm {{ !request('job_type') ? 'btn-primary' : 'btn-outline-secondary' }}">
           Semua Tipe
        </a>
        <a href="{{ route('siswa.jobs.index', ['job_type' => 'Kerja', 'search' => request('search')]) }}"
           class="btn btn-sm {{ request('job_type') == 'Kerja' ? 'btn-primary' : 'btn-outline-primary' }}">
           Kerja
        </a>
        <a href="{{ route('siswa.jobs.index', ['job_type' => 'PKL', 'search' => request('search')]) }}"
           class="btn btn-sm {{ request('job_type') == 'PKL' ? 'btn-primary' : 'btn-outline-primary' }}">
           PKL
        </a>
    </div>

    {{-- Filter Jurusan --}}
    <h5 class="fw-bold mb-3">Filter Berdasarkan Jurusan</h5>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('siswa.jobs.index', ['job_type' => request('job_type'), 'search' => request('search')]) }}"
           class="btn btn-sm {{ !request('major_id') ? 'btn-primary' : 'btn-outline-secondary' }}">
           Semua Jurusan
        </a>

        @foreach($majors as $major)
            <a href="{{ route('siswa.jobs.index', [
                'major_id' => $major->id,
                'job_type' => request('job_type'),
                'search' => request('search')
            ]) }}"
               class="btn btn-sm {{ request('major_id') == $major->id ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $major->name }}
            </a>
        @endforeach
    </div>

    {{-- Daftar Lowongan dengan Infinite Scroll --}}
    <div id="jobs-container">
        @include('siswa.partials.jobs_list', ['jobs' => $jobs])
    </div>

    {{-- Loading Indicator --}}
    <div id="loading-indicator" class="text-center mt-4" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2 text-muted">Memuat lowongan...</p>
    </div>
</div>

{{-- Infinite Scroll Script --}}
<script>
let isLoading = false;
let currentPage = 1;
const lastPage = {{ $jobs->lastPage() }};

function loadMoreJobs() {
    if (isLoading || currentPage >= lastPage) return;
    
    isLoading = true;
    currentPage++;
    
    const loadingIndicator = document.getElementById('loading-indicator');
    loadingIndicator.style.display = 'block';
    
    // Build URL dengan pagination
    const url = new URL(window.location.href);
    url.searchParams.set('page', currentPage);
    
    fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = html;
        const newJobs = tempDiv.querySelector('#jobs-container').innerHTML;
        
        document.getElementById('jobs-container').innerHTML += newJobs;
        loadingIndicator.style.display = 'none';
        isLoading = false;
        
        // Jika sudah sampai halaman terakhir, stop observer
        if (currentPage >= lastPage) {
            observer.disconnect();
        }
    })
    .catch(error => {
        console.error('Error loading more jobs:', error);
        loadingIndicator.style.display = 'none';
        isLoading = false;
        currentPage--; // Retry on next scroll
    });
}

// Intersection Observer untuk infinite scroll
const observer = new IntersectionObserver((entries) => {
    if (entries[0].isIntersecting) {
        loadMoreJobs();
    }
}, {
    rootMargin: '100px' // Load 100px sebelum mencapai bottom
});

// Observe loading indicator
const loadingIndicator = document.getElementById('loading-indicator');
if (loadingIndicator) {
    observer.observe(loadingIndicator);
}
</script>
@endsection
