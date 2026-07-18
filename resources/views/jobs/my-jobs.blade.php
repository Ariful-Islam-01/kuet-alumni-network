{{-- My Jobs Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('My Job Listings') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Manage jobs and internships you have posted to the network.') }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('jobs.index') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2" title="{{ __('Go to Job board') }}">
                    &larr; {{ __('Back to Board') }}
                </a>
                <a href="{{ route('jobs.create') }}" class="btn btn-brand btn-sm fw-semibold px-3 py-2" title="{{ __('Post a new job or internship opportunity') }}">
                    <svg class="me-1" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline-block; vertical-align: -2px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ __('Post Job') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">

                {{-- Success Messages Banner --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Empty Postings Check --}}
                @if ($jobs->isEmpty())
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                        <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <h2 class="h5 fw-bold mb-2 text-dark">{{ __('You have not posted any jobs yet.') }}</h2>
                        <p class="text-muted mb-0 small">{{ __('Click the button above to add your first job listing to the board.') }}</p>
                    </div>
                @else
                    {{-- List loop --}}
                    <div class="d-flex flex-column gap-3 mb-4">
                        @foreach ($jobs as $job)
                            <article class="card card-hover border-0 p-4 shadow-sm bg-white rounded-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <h2 class="h6 fw-bold text-dark mb-0">{{ $job->title }}</h2>
                                        @if($job->status === 'Open')
                                            <span class="badge badge-green rounded-pill px-2.5 py-1">{{ __('Open') }}</span>
                                        @else
                                            <span class="badge badge-red rounded-pill px-2.5 py-1">{{ __('Closed') }}</span>
                                        @endif
                                    </div>
                                    <div class="text-secondary small">
                                        <span class="fw-semibold text-brand">{{ $job->company }}</span> &bull; 
                                        <span>{{ $job->location ?: __('Location Unspecified') }}</span> &bull;
                                        <span>{{ $job->employment_type }}</span> &bull;
                                        <span>{{ $job->job_type }}</span>
                                    </div>
                                </div>
                                
                                {{-- Edit / Delete / Applicants buttons --}}
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('jobs.applicants', $job) }}" class="btn btn-outline-brand btn-sm px-3 py-1.5 fw-semibold" title="{{ __('Manage applications') }}">
                                        {{ __('Applicants') }} ({{ $job->applications()->count() }})
                                    </a>
                                    <a href="{{ route('jobs.show', $job) }}" class="btn btn-light border btn-sm px-3 py-1.5 fw-semibold text-dark" title="{{ __('View details') }}">
                                        {{ __('View') }}
                                    </a>
                                    <a href="{{ route('jobs.edit', $job) }}" class="btn btn-light border btn-sm px-3 py-1.5 fw-semibold text-dark" title="{{ __('Edit posting details') }}">
                                        {{ __('Edit') }}
                                    </a>
                                    <form action="{{ route('jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job posting?');" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-3 py-1.5 fw-semibold" title="{{ __('Delete posting permanently') }}">
                                            {{ __('Delete') }}
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- Pagination Links --}}
                    @if ($jobs->hasPages())
                        <nav class="d-flex justify-content-center" aria-label="{{ __('My Jobs Pagination') }}">
                            {{ $jobs->links() }}
                        </nav>
                    @endif
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
