{{-- My Jobs Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fs-4 fw-bold text-dark mb-0">
                {{ __('My Job Postings') }}
            </h1>
            <div class="d-flex gap-2">
                <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-2" style="border-radius: 8px;" title="{{ __('Go to Job board') }}">
                    {{ __('Back to Board') }}
                </a>
                <a href="{{ route('jobs.create') }}" class="btn btn-primary btn-sm fw-semibold px-3 py-2" style="border-radius: 8px;" title="{{ __('Post a new job or internship opportunity') }}">
                    <svg class="me-1" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline-block; vertical-align: -2px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ __('Post Job') }}
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Custom Page Styles for List --}}
    <style>
        .myjobs-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .job-row-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 2px 8px rgba(0,0,0,0.01);
            transition: all 0.2s ease;
        }
        .job-row-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }
        .badge-status-open {
            background-color: #d1fae5;
            color: #065f46;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
        }
        .badge-status-closed {
            background-color: #fee2e2;
            color: #991b1b;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
        }
    </style>

    <div class="container py-5">
        <div class="myjobs-container">

            {{-- Success Messages Banner --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Empty Postings Check --}}
            @if ($jobs->isEmpty())
                <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                    <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <h2 class="h5 fw-bold mb-2 text-dark">{{ __('You have not posted any jobs yet.') }}</h2>
                    <p class="text-muted mb-0 small">{{ __('Click the button above to add your first job listing to the board.') }}</p>
                </div>
            @else
                {{-- List loop --}}
                <div class="d-flex flex-column gap-3 mb-5">
                    @foreach ($jobs as $job)
                        <article class="job-row-card p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <h2 class="h6 fw-bold text-dark mb-0">{{ $job->title }}</h2>
                                    @if($job->status === 'Open')
                                        <span class="badge-status-open">{{ __('Open') }}</span>
                                    @else
                                        <span class="badge-status-closed">{{ __('Closed') }}</span>
                                    @endif
                                </div>
                                <div class="text-secondary small">
                                    <span class="fw-semibold">{{ $job->company }}</span> &bull; 
                                    <span>{{ $job->location ?: __('Location Unspecified') }}</span> &bull;
                                    <span>{{ $job->employment_type }}</span> &bull;
                                    <span>{{ $job->job_type }}</span>
                                </div>
                            </div>
                            
                            {{-- Edit / Delete buttons --}}
                            <div class="d-flex gap-2">
                                <a href="{{ route('jobs.applicants', $job) }}" class="btn btn-outline-info btn-sm px-3 py-2 fw-semibold" style="border-radius: 8px;" title="{{ __('Manage applications') }}">
                                    {{ __('Applicants') }} ({{ $job->applications()->count() }})
                                </a>
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-secondary btn-sm px-3 py-2 fw-semibold" style="border-radius: 8px;" title="{{ __('View details') }}">
                                    {{ __('View') }}
                                </a>
                                <a href="{{ route('jobs.edit', $job) }}" class="btn btn-outline-primary btn-sm px-3 py-2 fw-semibold" style="border-radius: 8px;" title="{{ __('Edit posting details') }}">
                                    {{ __('Edit') }}
                                </a>
                                <form action="{{ route('jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job posting?');" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3 py-2 fw-semibold" style="border-radius: 8px;" title="{{ __('Delete posting permanently') }}">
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
</x-app-layout>
