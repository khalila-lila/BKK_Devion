@extends('layouts.app')
@section('content')
<div class="container mt-4">

    {{-- Pencarian dan tombol add --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <form method="GET" action="{{ route('jobs.index') }}" class="input-group w-50">
            <input type="text" name="search" value="{{ request('search') }}"
                class="form-control" placeholder="Cari lowongan...">
            <button class="btn btn-primary" type="submit">Cari</button>
        </form>
        @auth
            @if(auth()->user()->role === 'company')
                <a href="{{ route('jobs.create') }}" class="btn btn-primary mb-3">+ Add Pekerjaan</a>
            @endif
        @endauth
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
    <h5 class="fw-bold mb-3">Kategori Jurusan</h5>
    <div class="d-flex flex-wrap gap-2 mb-4">
        @php
            $majors = App\Models\Major::all();
        @endphp

        <a href="{{ route('jobs.index') }}"
           class="btn btn-sm {{ request('major_id') ? 'btn-outline-secondary' : 'btn-primary' }}">
           Semua Jurusan
        </a>

        @foreach($majors as $major)
            <a href="{{ route('jobs.index', ['major_id' => $major->id, 'search' => request('search')]) }}"
               class="btn btn-sm {{ request('major_id') == $major->id ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $major->name }}
            </a>
        @endforeach
    </div>
    {{-- Card Lowongan --}}
<div class="container mt-4">
    <h2>Dashboard Perusahaan Saya</h2>

    @include('jobs.job-cards', ['jobs' => $jobs, 'showPagination' => true])
</div>
@endsection
