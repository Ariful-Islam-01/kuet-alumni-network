{{-- My Applications List Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('My Job Applications') }}
        </h1>
    </x-slot>

    {{-- Custom Page Styles --}}
    <style>
        .applications-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .application-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 2px 8px rgba(0,0,0,0.01);
            transition: all 0.2s ease;
        }
        .application-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }
        .badge-status-pending {
            background-color: #fef3c7;
            color: #d97706;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
        }
        .badge-status-shortlisted {
            background-color: #d1fae5;
            color: #065f46;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
        }
        .badge-status-rejected {
            background-color: #fee2e2;
            color: #991b1b;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
        }
    </style>

    <div class="container py-5">
        <div class="applications-container">

            {{-- Success Messages Banner --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Empty Applications Check --}}
            @if ($applications->isEmpty())
                <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                    <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <h2 class="h5 fw-bold mb-2 text-dark">{{ __('You have not applied for any jobs yet.') }}</h2>
                    <p class="text-muted mb-0 small">{{ __('Explore the Job Board to find and apply for exciting opportunities.') }}</p>
                </div>
            @else
                {{-- Applications List loop --}}
                <div class="d-flex flex-column gap-3 mb-5">
                    @foreach ($applications as $application)
                        @php
                            // Display application status: Pending, Shortlisted, Rejected.
                            $statusMapping = [
                                'applied' => 'Pending',
                                'Pending' => 'Pending',
                                'Shortlisted' => 'Shortlisted',
                                'Rejected' => 'Rejected',
                            ];
                            $displayStatus = $statusMapping[$application->status] ?? 'Pending';
                        @endphp
                        <article class="application-card p-3 p-md-4 d-flex justify-content-between align-items-center gap-3">
                            <div>
                                <h2 class="h6 fw-bold text-dark mb-1">
                                    {{ $application->job?->title ?: __('Job Listing Deleted') }}
                                </h2>
                                <div class="text-secondary small">
                                    <span class="fw-semibold text-dark">{{ $application->job?->company ?: __('Unknown Company') }}</span> &bull; 
                                    <span>{{ __('Applied on ') }}{{ $application->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                            
                            {{-- Status tags --}}
                            <div>
                                @if($displayStatus === 'Shortlisted')
                                    <span class="badge-status-shortlisted">{{ __('Shortlisted') }}</span>
                                @elseif($displayStatus === 'Rejected')
                                    <span class="badge-status-rejected">{{ __('Rejected') }}</span>
                                @else
                                    <span class="badge-status-pending">{{ __('Pending') }}</span>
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
</x-app-layout>
