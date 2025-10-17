{{-- resources/views/jobs/partials/job-cards.blade.php --}}
<div class="row g-4">
    @forelse ($jobs as $job)
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ $job->user->company_logo ? asset('storage/' . $job->user->company_logo) : asset('images/default-logo.png') }}"
                         alt="Logo Perusahaan" class="rounded-circle border me-3"
                         width="50" height="50">
                    <div>
                        <h6 class="mb-0 fw-bold">{{ $job->user->company_name ?? 'Nama Perusahaan' }}</h6>
                        <small class="text-muted">{{ $job->user->address ?? 'Alamat tidak tersedia' }}</small>
                    </div>
                </div>

                <h5 class="fw-semibold text-primary">{{ $job->title }}</h5>
                <p class="text-muted small mb-2">{{ Str::limit($job->description, 100) }}</p>

                <ul class="list-unstyled small text-secondary mb-3">
                    <li>📌 {{ $job->address }}</li>
                    <li>⏰ Mulai: {{ \Carbon\Carbon::parse($job->start_date)->format('d M Y') }}</li>
                    <li>⏰ Berakhir: {{ \Carbon\Carbon::parse($job->end_date)->format('d M Y') }}</li>
                    <li>🎓 {{ $job->major->name }}</li>
                    <li>📝 {{ $job->job_type }}</li>
                </ul>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                    @auth
                        @if(auth()->user()->role === 'company' && auth()->id() == $job->user_id)
                            <div>
                                <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>
                                <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">🗑 Hapus</button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                @if(auth()->check() && auth()->user()->role === 'company')
                    Belum ada lowongan yang dibuat. <a href="{{ route('jobs.create') }}">Buat lowongan pertama!</a>
                @else
                    Belum ada lowongan tersedia.
                @endif
            </div>
        </div>
    @endforelse
</div>

@if(isset($showPagination) && $showPagination && $jobs->count())
    <div class="d-flex justify-content-center mt-4">
        {{ $jobs->withQueryString()->links() }}
    </div>
@endif