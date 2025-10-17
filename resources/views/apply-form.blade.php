@extends('layouts.app')

@section('content')
<div class="school-header text-center" style="background: linear-gradient(135deg, #67BDEC, #2a5298); color: white; padding: 2rem 0; margin: -2rem -15px 2rem -15px;">
    <div class="container-fluid">
        <h1 class="display-8 fw-bold mb-1">Masukkan Data Dirimu</h1>
        <p>Daftarkan diri Anda sebagai kandidat dan buktikan kesiapan untuk membangun  karir</p>
    </div>
</div>

<div class="container mb-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('apply.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="job_id" value="{{ $job->id }}">

        <!-- Section Data Pribadi -->
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_lengkap" class="form-label required">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                               value="{{ auth()->user()->name }}" readonly
                               placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nis" class="form-label required">NIS</label>
                        <input type="text" class="form-control" id="nis" name="nis"
                               value="{{ auth()->user()->nis }}" readonly
                               placeholder="Masukkan NIS" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label required">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="{{ auth()->user()->email ?? auth()->user()->nis . '@student.sch.id' }}"
                               placeholder="nama@email.com" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="no_hp" class="form-label required">No. Telepon</label>
                        <input type="tel" class="form-control" id="no_hp" name="no_hp"
                               value="{{ auth()->user()->telephone ?? '' }}"
                               placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>

                <div class="mb-4">
        <label for="jurusan" class="form-label required">Jurusan</label>
                        <select name="major_id" class="form-select" required>
                            <option value="">Pilih Jurusan</option>
                            @foreach($majors as $major)
                                <option value="{{ $major->id }}">{{ $major->name }}</option>
                            @endforeach
                        </select>
                    </div>
            </div>
        </div>

        <!-- Section Upload Dokumen -->
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">CV atau Surat Lamaran</label>
                        <div class="upload-area" style="border: 2px dashed #dee2e6; border-radius: 8px; padding: 1rem; text-align: center; background: white; transition: all 0.3s ease;">
                            <i class="bi bi-cloud-upload fs-4 text-muted mb-2"></i>
                            <p class="mb-1 small">Drag & drop file atau klik untuk upload</p>
                            <p class="text-muted" style="font-size: 0.75rem;">Format: PDF, DOC, DOCX (Max: 2MB)</p>
                            <input type="file" class="form-control d-none" id="cv" name="cv"
                                   accept=".pdf,.doc,.docx" required>
                            <button type="button" class="btn btn-outline-primary btn-sm mt-1" style="padding: 3px 10px; font-size: 0.7rem;"
                                    onclick="document.getElementById('cv').click()">
                                Pilih File
                            </button>
                            <div id="cvFileName" class="mt-1 small text-success" style="font-size: 0.7rem;"></div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sertifikat (Opsional)</label>
                        <div class="upload-area" style="border: 2px dashed #dee2e6; border-radius: 8px; padding: 1rem; text-align: center; background: white; transition: all 0.3s ease;">
                            <i class="bi bi-file-earmark-text fs-4 text-muted mb-2"></i>
                            <p class="mb-1 small">Drag & drop file atau klik untuk upload</p>
                            <p class="text-muted" style="font-size: 0.75rem;">Format: PDF, DOC, DOCX, JPG, PNG (Max: 2MB)</p>
                            <input type="file" class="form-control d-none" id="sertifikat" name="sertifikat"
                                   accept=".pdf,.doc,.docx,.jpg,.png">
                            <button type="button" class="btn btn-outline-primary btn-sm mt-1" style="padding: 3px 10px; font-size: 0.7rem;"
                                    onclick="document.getElementById('sertifikat').click()">
                                Pilih File
                            </button>
                            <div id="sertifikatFileName" class="mt-1 small text-success" style="font-size: 0.7rem;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Submit -->
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary me-2" style="background: linear-gradient(135deg, #1e3c72, #2a5298); border: none; padding: 8px 20px;">
                Kirim Lamaran
            </button>
            <a href="{{ route('siswa.jobs.index') }}" class="btn btn-secondary" style="padding: 8px 20px;">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

<script>
    // Show selected file names dengan styling yang lebih baik
    document.getElementById('cv').addEventListener('change', function(e) {
        if (e.target.files[0]) {
            const fileName = e.target.files[0].name;
            const fileSize = (e.target.files[0].size / 1024 / 1024).toFixed(2); // MB
            document.getElementById('cvFileName').innerHTML =
                '<strong>✅ File terpilih:</strong> ' + fileName + ' (' + fileSize + ' MB)';
        }
    });

    document.getElementById('sertifikat').addEventListener('change', function(e) {
        if (e.target.files[0]) {
            const fileName = e.target.files[0].name;
            const fileSize = (e.target.files[0].size / 1024 / 1024).toFixed(2); // MB
            document.getElementById('sertifikatFileName').innerHTML =
                '<strong>✅ File terpilih:</strong> ' + fileName + ' (' + fileSize + ' MB)';
        } else {
            document.getElementById('sertifikatFileName').innerHTML = '';
        }
    });

    // File upload area interactions
    const uploadAreas = document.querySelectorAll('.upload-area');
    uploadAreas.forEach(area => {
        const input = area.querySelector('input[type="file"]');
        const fileNameDiv = area.querySelector('div[id$="FileName"]');

        area.addEventListener('click', (e) => {
            if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'BUTTON') {
                input.click();
            }
        });

        area.addEventListener('dragover', (e) => {
            e.preventDefault();
            area.style.borderColor = '#2a5298';
            area.style.background = '#e9ecef';
        });

        area.addEventListener('dragleave', () => {
            area.style.borderColor = '#dee2e6';
            area.style.background = 'white';
        });

        area.addEventListener('drop', (e) => {
            e.preventDefault();
            area.style.borderColor = '#dee2e6';
            area.style.background = 'white';

            if (e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                if (fileNameDiv) {
                    const fileName = e.dataTransfer.files[0].name;
                    const fileSize = (e.dataTransfer.files[0].size / 1024 / 1024).toFixed(2);
                    fileNameDiv.innerHTML = '<strong>File:</strong> ' + fileName + ' (' + fileSize + ' MB)';
                }
            }
        });
    });
</script>
@endsection
