{{-- My Applications List Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('My Job Applications') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Track your professional opportunities and application status.') }}</p>
            </div>
            <a href="{{ route('jobs.index') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Browse Jobs') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">

                {{-- Success Messages Banner --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Empty Applications Check --}}
                @if ($applications->isEmpty())
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                        <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <h2 class="h5 fw-bold mb-2 text-dark">{{ __('You have not applied for any jobs yet.') }}</h2>
                        <p class="text-muted mb-0 small">{{ __('Explore the Job Board to find and apply for exciting opportunities.') }}</p>
                    </div>
                @else
                    {{-- Applications List loop --}}
                    <div class="d-flex flex-column gap-3 mb-4">
                        @foreach ($applications as $application)
                            @php
                                $statusMapping = [
                                    'applied' => 'Pending',
                                    'Pending' => 'Pending',
                                    'Shortlisted' => 'Shortlisted',
                                    'Rejected' => 'Rejected',
                                ];
                                $displayStatus = $statusMapping[$application->status] ?? 'Pending';
                            @endphp
                            <article class="card card-hover border-0 p-4 shadow-sm bg-white rounded-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                <div>
                                    <h2 class="h6 fw-bold text-dark mb-1">
                                        {{ $application->job?->title ?: __('Job Listing Deleted') }}
                                    </h2>
                                    <div class="text-secondary small">
                                        <span class="fw-semibold text-brand">{{ $application->job?->company ?: __('Unknown Company') }}</span> &bull; 
                                        <span>{{ __('Applied on ') }}{{ $application->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                                
                                {{-- Status tags & View button --}}
                                <div class="d-flex align-items-center gap-3">
                                    @if($displayStatus === 'Shortlisted')
                                        <span class="badge badge-green rounded-pill px-3 py-1.5">{{ __('Shortlisted') }}</span>
                                    @elseif($displayStatus === 'Rejected')
                                        <span class="badge badge-red rounded-pill px-3 py-1.5">{{ __('Rejected') }}</span>
                                    @else
                                        <span class="badge badge-amber rounded-pill px-3 py-1.5">{{ __('Pending') }}</span>
                                    @endif

                                    @if($application->job)
                                        <a href="{{ route('jobs.show', $application->job) }}" class="btn btn-outline-brand btn-sm px-3 py-1.5 fw-semibold">
                                            {{ __('View Job') }}
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- Pagination Links --}}
                    @if ($applications->hasPages())
                        <nav class="d-flex justify-content-center" aria-label="{{ __('My Applications Pagination') }}">
                            {{ $applications->links() }}
                        </nav>
                    @endif
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
