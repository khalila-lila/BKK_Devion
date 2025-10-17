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
            <a href="{{ route('jobs.index') }}" class="btn btn-secondary">Kembali</a>
            @auth
                @if(auth()->user()->role === 'company' && auth()->id() == $job->user_id)
                    <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection