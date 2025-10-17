@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Lowongan</h2>

    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('jobs.update', $job->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-2">
            <label>Judul Lowongan</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $job->title) }}" required>
        </div>
        <div class="mb-2">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $job->description) }}</textarea>
        </div>
        <div class="mb-2">
            <label>Alamat</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $job->address) }}" required>
        </div>
        <div class="mb-2">
            <label>Jenis Lowongan</label>
            <select name="job_type" class="form-control" required>
                <option value="PKL" {{ $job->job_type == 'PKL' ? 'selected' : '' }}>PKL</option>
                <option value="Kerja" {{ $job->job_type == 'Kerja' ? 'selected' : '' }}>Kerja</option>
            </select>
        </div>
        <div class="mb-2">
            <label>Kategori Jurusan</label>
            <select name="major_id" class="form-control" required>
                <option value="">-- Pilih Jurusan --</option>
                @foreach($majors as $major)
                    <option value="{{ $major->id }}" {{ $job->major_id == $major->id ? 'selected' : '' }}>{{ $major->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-2">
            <label>Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control"
                   value="{{ old('start_date', $job->start_date ? $job->start_date->format('Y-m-d') : '') }}" required>
        </div>
        <div class="mb-2">
            <label>Tanggal Berakhir</label>
            <input type="date" name="end_date" class="form-control"
                   value="{{ old('end_date', $job->end_date ? $job->end_date->format('Y-m-d') : '') }}" required>
        </div>

        <button type="submit" class="btn btn-success mt-3">Update</button>
        <a href="{{ route('jobs.index') }}" class="btn btn-secondary mt-3">Batal</a>
    </form>
</div>
@endsection