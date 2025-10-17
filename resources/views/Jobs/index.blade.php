
@extends('layouts.app')
@section('content')
<div class="container mt-4">

    {{-- Flash message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Pencarian & tombol tambah --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <form class="input-group w-50" method="GET" action="{{ route('jobs.index') }}">
            <input type="text" name="search" class="form-control" placeholder="Cari lowongan..." value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit">Cari</button>
        </form>
        @auth
            @if(auth()->user()->role === 'company')
                <a href="{{ route('jobs.create') }}" class="btn btn-primary">+ Add Pekerjaan</a>
            @endif
        @endauth
    </div>

    {{-- Filter Tipe (PKL & Kerja) --}}
    <h5 class="fw-bold mb-3">Filter Berdasarkan Tipe</h5>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="?"
           class="btn btn-sm {{ !request('job_type') ? 'btn-primary' : 'btn-outline-secondary' }}">
           Semua Tipe
        </a>
        <a href="{{ route('jobs.index', ['job_type' => 'Kerja', 'search' => request('search')]) }}"
           class="btn btn-sm {{ request('job_type') == 'Kerja' ? 'btn-primary' : 'btn-outline-primary' }}">
           Kerja
        </a>
        <a href="{{ route('jobs.index', ['job_type' => 'PKL', 'search' => request('search')]) }}"
           class="btn btn-sm {{ request('job_type') == 'PKL' ? 'btn-primary' : 'btn-outline-primary' }}">
           PKL
        </a>
    </div>

    {{-- Filter Jurusan --}}
    <h5 class="fw-bold mb-3">Filter Berdasarkan Jurusan</h5>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('jobs.index', ['job_type' => request('job_type'), 'search' => request('search')]) }}"
           class="btn btn-sm {{ !request('major_id') ? 'btn-primary' : 'btn-outline-secondary' }}">
           Semua Jurusan
        </a>

        @foreach($majors as $major)
            <a href="{{ route('jobs.index', [
                'major_id' => $major->id,
                'job_type' => request('job_type'),
                'search' => request('search')
            ]) }}"
               class="btn btn-sm {{ request('major_id') == $major->id ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $major->name }}
            </a>
        @endforeach
    </div>

    {{-- Daftar Lowongan dengan AJAX Container --}}
    <div id="jobs-container">
        @include('jobs.partials.jobs_list', ['jobs' => $jobs])
    </div>

    {{-- Load More Button --}}
    @if($jobs->hasMorePages())
        <div class="text-center mt-4" id="load-more-container">
            <button id="load-more-btn" class="btn btn-primary" 
                    data-next-page="{{ $jobs->currentPage() + 1 }}"
                    data-last-page="{{ $jobs->lastPage() }}"
                    data-current-url="{{ request()->fullUrl() }}">
                <span id="load-more-text">Load More Jobs</span>
                <div id="load-more-spinner" class="spinner-border spinner-border-sm d-none" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </button>
        </div>
    @endif
</div>

{{-- AJAX Script untuk Load More --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadMoreBtn = document.getElementById('load-more-btn');
    
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            const nextPage = this.dataset.nextPage;
            const lastPage = parseInt(this.dataset.lastPage);
            const currentUrl = this.dataset.currentUrl;
            
            // Show loading state
            const loadMoreText = document.getElementById('load-more-text');
            const loadMoreSpinner = document.getElementById('load-more-spinner');
            
            loadMoreText.textContent = 'Loading...';
            loadMoreSpinner.classList.remove('d-none');
            this.disabled = true;
            
            // Build URL dengan pagination
            let url = new URL(currentUrl, window.location.origin);
            url.searchParams.set('page', nextPage);
            
            // AJAX request
            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                // Append new jobs to container
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;
                const newJobs = tempDiv.querySelector('#jobs-container').innerHTML;
                
                document.getElementById('jobs-container').innerHTML += newJobs;
                
                // Update button state
                this.dataset.nextPage = parseInt(nextPage) + 1;
                
                if (parseInt(nextPage) >= lastPage) {
                    this.style.display = 'none';
                } else {
                    loadMoreText.textContent = 'Load More Jobs';
                    loadMoreSpinner.classList.add('d-none');
                    this.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error loading more jobs:', error);
                loadMoreText.textContent = 'Error! Click to retry';
                loadMoreSpinner.classList.add('d-none');
                this.disabled = false;
            });
        });
    }
});
</script>
@endsection
