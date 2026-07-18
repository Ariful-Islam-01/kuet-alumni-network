{{-- Job Details Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Job Details') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Position breakdown and application requirements.') }}</p>
            </div>
            <a href="{{ route('jobs.index') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2" title="{{ __('Back to Job board') }}">
                &larr; {{ __('Back to Board') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row g-4">

            {{-- Main Content Block --}}
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    {{-- Header block --}}
                    <div class="p-4 p-md-5" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-bottom: 1px solid #bbf7d0;">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge badge-green rounded-pill px-3 py-1.5">{{ $job->employment_type }}</span>
                            <span class="badge badge-gray rounded-pill px-3 py-1.5">{{ $job->job_type }}</span>
                            @if($job->status === 'Open')
                                <span class="badge badge-blue rounded-pill px-3 py-1.5">{{ __('Open') }}</span>
                            @else
                                <span class="badge badge-red rounded-pill px-3 py-1.5">{{ __('Closed') }}</span>
                            @endif
                        </div>

                        <h2 class="h3 fw-bold text-dark mb-1">{{ $job->title }}</h2>
                        <h3 class="h5 text-brand fw-semibold mb-4">{{ $job->company }}</h3>

                        <div class="row g-3 text-muted small">
                            <div class="col-6 col-md-4">
                                <span class="d-block fw-bold text-secondary text-uppercase text-xs">{{ __('Location') }}</span>
                                <span class="text-dark fw-semibold">{{ $job->location ?: __('Remote/Specified') }}</span>
                            </div>
                            <div class="col-6 col-md-4">
                                <span class="d-block fw-bold text-secondary text-uppercase text-xs">{{ __('Deadline') }}</span>
                                <span class="text-dark fw-semibold">{{ $job->application_deadline ? $job->application_deadline->format('M d, Y') : __('No Deadline') }}</span>
                            </div>
                            <div class="col-6 col-md-4">
                                <span class="d-block fw-bold text-secondary text-uppercase text-xs">{{ __('Posted By') }}</span>
                                <span class="text-dark fw-semibold">{{ $job->user?->name ?: __('Alumni Network') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Body contents --}}
                    <div class="card-body p-4 p-md-5">
                        
                        {{-- Description --}}
                        <div class="mb-5">
                            <h4 class="section-title mb-3" style="color: #16a34a; font-weight: 700; font-size: 1.1rem; border-bottom: 2px solid #dcfce7; pb: 8px;">{{ __('Job Description') }}</h4>
                            <div class="text-secondary" style="font-size: 0.95rem; line-height: 1.75; white-space: pre-wrap;">{{ $job->description }}</div>
                        </div>

                        {{-- Requirements --}}
                        @if($job->requirements)
                            <div class="mb-5">
                                <h4 class="section-title mb-3" style="color: #16a34a; font-weight: 700; font-size: 1.1rem; border-bottom: 2px solid #dcfce7; pb: 8px;">{{ __('Requirements') }}</h4>
                                <div class="text-secondary" style="font-size: 0.95rem; line-height: 1.75; white-space: pre-wrap;">{{ $job->requirements }}</div>
                            </div>
                        @endif

                        {{-- Operations actions for the owner --}}
                        @if(auth()->user()->isAlumni() && $job->user_id === auth()->id())
                            <div class="d-flex gap-3 justify-content-end border-top pt-4 mt-4" style="border-top: 1px solid #e2e8f0 !important;">
                                <a href="{{ route('jobs.edit', $job) }}" class="btn btn-outline-brand px-4 py-2 fw-semibold btn-sm" title="{{ __('Edit job posting details') }}">
                                    {{ __('Edit Posting') }}
                                </a>
                                <form action="{{ route('jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job posting?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger px-4 py-2 fw-semibold btn-sm" title="{{ __('Delete this job posting permanently') }}">
                                        {{ __('Delete Posting') }}
                                    </button>
                                </form>
                            </div>
                        @endif

                        {{-- Student Application Actions --}}
                        @if(auth()->user()->isStudent())
                            <div class="d-flex justify-content-center border-top pt-4 mt-4" style="border-top: 1px solid #e2e8f0 !important;">
                                @if($job->status !== 'Open')
                                    <button class="btn btn-secondary px-5 py-3 fw-bold disabled rounded-3" style="font-size: 1rem;">
                                        {{ __('Job Posting Closed') }}
                                    </button>
                                @else
                                    @php
                                        $alreadyApplied = $job->applications()->where('student_id', auth()->id())->exists();
                                    @endphp
                                    @if($alreadyApplied)
                                        <button class="btn btn-success px-5 py-3 fw-bold disabled d-inline-flex align-items-center gap-2 rounded-3" style="font-size: 1rem; background-color: #16a34a; border-color: #16a34a;">
                                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ __('Applied') }}
                                        </button>
                                    @else
                                        <a href="{{ route('jobs.apply', $job) }}" class="btn btn-brand px-5 py-3 fw-bold rounded-3" style="font-size: 1rem;" title="{{ __('Apply for this position') }}">
                                            {{ __('Apply for this Job') }}
                                        </a>
                                    @endif
                                @endif
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3">{{ __('Organization Information') }}</h5>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center fw-bold text-brand" style="width: 48px; height: 48px; background: #dcfce7; font-size: 1.25rem;">
                            {{ strtoupper(substr($job->company, 0, 1)) }}
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">{{ $job->company }}</h6>
                            <span class="text-muted small">{{ $job->location ?: __('Location Unspecified') }}</span>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="small text-muted mb-2">
                        <strong class="text-dark d-block mb-1">{{ __('Posting Date:') }}</strong>
                        {{ $job->created_at->format('M d, Y') }} ({{ $job->created_at->diffForHumans() }})
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
