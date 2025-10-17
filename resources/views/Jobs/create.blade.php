@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm rounded-4">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Tambah Lowongan</h3>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('jobs.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Judul Lowongan</label>
                    <input type="text" name="title" class="form-control" placeholder="Masukkan judul lowongan" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="5" placeholder="Masukkan deskripsi pekerjaan" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="address" class="form-control" placeholder="Masukkan alamat pekerjaan" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Jenis Lowongan</label>
                        <select name="job_type" class="form-select" required>
                            <option value="PKL">PKL</option>
                            <option value="Kerja">Kerja</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori Jurusan</label>
                        <select name="major_id" class="form-select" required>
                            <option value="">Pilih Jurusan</option>
                            @foreach($majors as $major)
                                <option value="{{ $major->id }}">{{ $major->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Berakhir</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">Simpan Lowongan</button>
            </form>
        </div>
    </div>
</div>
@endsection