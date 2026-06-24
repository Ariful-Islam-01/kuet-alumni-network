{{-- Student Mentorship Dashboard Requests Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('My Mentorship Requests') }}
        </h1>
    </x-slot>

    {{-- Custom Page Styles --}}
    <style>
        .mentorships-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .request-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 2px 8px rgba(0,0,0,0.01);
            transition: all 0.2s ease;
        }
        .request-card:hover {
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
        .badge-status-accepted {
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
        <div class="mentorships-container">

            {{-- Success Messages Banner --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Empty Requests Check --}}
            @if ($requests->isEmpty())
                <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                    <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <h2 class="h5 fw-bold mb-2 text-dark">{{ __('You have not requested any mentorships yet.') }}</h2>
                    <p class="text-muted mb-0 small">{{ __('Explore the Alumni Directory to find a mentor and request their guidance.') }}</p>
                </div>
            @else
                {{-- Requests list loop --}}
                <div class="d-flex flex-column gap-3 mb-5">
                    @foreach ($requests as $request)
                        @php
                            // Normalize status displays Pending, Accepted, Rejected.
                            $statusMapping = [
                                'pending' => 'Pending',
                                'accepted' => 'Accepted',
                                'rejected' => 'Rejected',
                                'Pending' => 'Pending',
                                'Accepted' => 'Accepted',
                                'Rejected' => 'Rejected',
                            ];
                            $displayStatus = $statusMapping[$request->status] ?? 'Pending';
                        @endphp
                        <article class="request-card p-3 p-md-4 d-flex justify-content-between align-items-center gap-3">
                            <div>
                                <h2 class="h6 fw-bold text-dark mb-1">
                                    {{ $request->mentor?->name ?: __('Unknown Mentor') }}
                                </h2>
                                <div class="text-secondary small">
                                    <span class="fw-semibold text-dark">
                                        {{ $request->mentor?->profile?->department ?: __('Dept. Unspecified') }}
                                    </span>
                                    @if($request->mentor?->profile?->company)
                                         &bull; <span>{{ $request->mentor?->profile?->company }}</span>
                                    @endif
                                     &bull; 
                                    <span>{{ __('Requested on ') }}{{ $request->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="text-muted small mt-2 italic" style="font-size: 0.85rem; max-width: 600px; white-space: pre-wrap;">
                                    <strong>{{ __('My Intro: ') }}</strong>{{ $request->message }}
                                </div>
                            </div>
                            
                            {{-- Status tags (read-only) --}}
                            <div>
                                @if($displayStatus === 'Accepted')
                                    <span class="badge-status-accepted">{{ __('Accepted') }}</span>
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
                @if ($requests->hasPages())
                    <nav class="d-flex justify-content-center" aria-label="{{ __('Mentorship requests pagination') }}">
                        {{ $requests->links() }}
                    </nav>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>
