<div class="row g-4">
    @forelse($jobs as $job)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm p-3 rounded-4">
                {{-- Header Logo + Perusahaan --}}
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
                    <li>📝 Tipe:
                        <span class="badge {{ $job->job_type == 'PKL' ? 'bg-warning text-dark' : 'bg-success' }}">
                            {{ $job->job_type == 'PKL' ? '🔰 PKL' : '💼 LOWONGAN KERJA' }}
                        </span>
                    </li>
                </ul>

                {{-- TOMBOL --}}
                <div class="d-flex justify-content-between align-items-center mt-auto">
                    <a href="{{ route('siswa.jobs.show', $job->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>

                    @auth
                        @php
                            $currentYear = date('Y');
                            $isSiswa = auth()->user()->year_released > $currentYear;
                            $isAlumni = auth()->user()->year_released <= $currentYear;
                        @endphp

                        @if(($isSiswa && $job->job_type === 'PKL') || ($isAlumni && $job->job_type === 'Kerja'))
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
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                Belum ada lowongan tersedia.
            </div>
        </div>
    @endforelse
</div>
