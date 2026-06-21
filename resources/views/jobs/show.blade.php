{{-- Job Details Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fs-4 fw-bold text-dark mb-0">
                {{ __('Job Details') }}
            </h1>
            <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-2" style="border-radius: 8px;" title="{{ __('Back to Job board') }}">
                {{ __('Back to Board') }}
            </a>
        </div>
    </x-slot>

    {{-- Details Styling --}}
    <style>
        .details-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .details-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }
        .details-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 30px;
        }
        .badge-type {
            background-color: #e0e7ff;
            color: #4f46e5;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 50px;
        }
        .badge-mode {
            background-color: #f1f5f9;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 50px;
        }
        .badge-status-open {
            background-color: #d1fae5;
            color: #065f46;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 50px;
        }
        .badge-status-closed {
            background-color: #fee2e2;
            color: #991b1b;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 50px;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e1b4b;
            border-bottom: 2px solid #e0e7ff;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
    </style>

    <div class="container py-5">
        <div class="details-container">

            <div class="details-card rounded-4 overflow-hidden shadow-sm">
                {{-- Header block --}}
                <div class="details-header">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge-type">{{ $job->employment_type }}</span>
                        <span class="badge-mode">{{ $job->job_type }}</span>
                        @if($job->status === 'Open')
                            <span class="badge-status-open">{{ __('Open') }}</span>
                        @else
                            <span class="badge-status-closed">{{ __('Closed') }}</span>
                        @endif
                    </div>

                    <h2 class="h3 fw-bold text-dark mb-1">{{ $job->title }}</h2>
                    <h3 class="h5 text-secondary fw-semibold mb-4">{{ $job->company }}</h3>

                    <div class="row g-3 text-muted" style="font-size: 0.9rem;">
                        <div class="col-6 col-md-4">
                            <span class="d-block fw-bold text-secondary text-uppercase" style="font-size: 0.75rem;">{{ __('Location') }}</span>
                            <span class="text-dark">{{ $job->location ?: __('Remote/Specified') }}</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <span class="d-block fw-bold text-secondary text-uppercase" style="font-size: 0.75rem;">{{ __('Deadline') }}</span>
                            <span class="text-dark">{{ $job->application_deadline ? $job->application_deadline->format('M d, Y') : __('No Deadline') }}</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <span class="d-block fw-bold text-secondary text-uppercase" style="font-size: 0.75rem;">{{ __('Posted By') }}</span>
                            <span class="text-dark">{{ $job->user?->name ?: __('Alumni Network') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Body contents --}}
                <div class="card-body p-4 p-md-5 bg-white">
                    
                    {{-- Description --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Job Description') }}</h4>
                        <div class="text-secondary" style="font-size: 0.95rem; line-height: 1.7; white-space: pre-wrap;">{{ $job->description }}</div>
                    </div>

                    {{-- Requirements --}}
                    @if($job->requirements)
                        <div class="mb-5">
                            <h4 class="section-title">{{ __('Requirements') }}</h4>
                            <div class="text-secondary" style="font-size: 0.95rem; line-height: 1.7; white-space: pre-wrap;">{{ $job->requirements }}</div>
                        </div>
                    @endif

                    {{-- Operations actions for the owner --}}
                    @if(auth()->user()->isAlumni() && $job->user_id === auth()->id())
                        <div class="d-flex gap-3 justify-content-end border-top pt-4 mt-4" style="border-top: 1px solid #e2e8f0 !important;">
                            <a href="{{ route('jobs.edit', $job) }}" class="btn btn-outline-primary px-4 py-2 fw-semibold" style="border-radius: 8px;" title="{{ __('Edit job posting details') }}">
                                {{ __('Edit Posting') }}
                            </a>
                            <form action="{{ route('jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job posting?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger px-4 py-2 fw-semibold" style="border-radius: 8px;" title="{{ __('Delete this job posting permanently') }}">
                                    {{ __('Delete Posting') }}
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- Student Application Actions --}}
                    @if(auth()->user()->isStudent())
                        <div class="d-flex justify-content-center border-top pt-4 mt-4" style="border-top: 1px solid #e2e8f0 !important;">
                            @if($job->status !== 'Open')
                                <button class="btn btn-secondary px-5 py-3 fw-bold disabled" style="border-radius: 12px; font-size: 1rem;">
                                    {{ __('Job Posting Closed') }}
                                </button>
                            @else
                                @php
                                    $alreadyApplied = $job->applications()->where('student_id', auth()->id())->exists();
                                @endphp
                                @if($alreadyApplied)
                                    <button class="btn btn-success px-5 py-3 fw-bold disabled d-inline-flex align-items-center gap-2" style="border-radius: 12px; font-size: 1rem;">
                                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ __('Applied') }}
                                    </button>
                                @else
                                    <a href="{{ route('jobs.apply', $job) }}" class="btn btn-primary px-5 py-3 fw-bold" style="border-radius: 12px; font-size: 1rem;" title="{{ __('Apply for this position') }}">
                                        {{ __('Apply for this Job') }}
                                    </a>
                                @endif
                            @endif
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
