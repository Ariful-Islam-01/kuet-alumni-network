{{-- Incoming Mentorship Requests Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Incoming Mentorship Requests') }}
        </h1>
    </x-slot>

    {{-- Styling --}}
    <style>
        .requests-container {
            max-width: 950px;
            margin: 0 auto;
        }
        .request-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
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
        <div class="requests-container">

            {{-- Success Messages Banner --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Empty incoming requests check --}}
            @if ($requests->isEmpty())
                <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                    <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 012 2v3a2 2 0 01-2 2H4a2 2 0 01-2-2v-3a2 2 0 012-2m16 0V9a2 2 0 00-2-2H6a2 2 0 00-2 2v4M2 17h16" />
                    </svg>
                    <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No mentorship requests received.') }}</h2>
                    <p class="text-muted mb-0 small">{{ __('Requests from students seeking mentorship will appear here.') }}</p>
                </div>
            @else
                {{-- Requests list --}}
                <div class="d-flex flex-column gap-4 mb-5">
                    @foreach ($requests as $request)
                        @php
                            // Normalize status displays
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
                        <article class="request-card p-4 shadow-sm bg-white">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <h2 class="h5 fw-bold text-dark mb-0">{{ $request->student?->name ?: __('Unknown Student') }}</h2>
                                        @if($displayStatus === 'Accepted')
                                            <span class="badge-status-accepted">{{ __('Accepted') }}</span>
                                        @elseif($displayStatus === 'Rejected')
                                            <span class="badge-status-rejected">{{ __('Rejected') }}</span>
                                        @else
                                            <span class="badge-status-pending">{{ __('Pending') }}</span>
                                        @endif
                                    </div>
                                    <div class="text-secondary small mb-3">
                                        {{ $request->student?->profile?->department ?: __('Dept. Unspecified') }} 
                                        &bull; 
                                        {{ __('Batch ') }}{{ $request->student?->profile?->batch ?: __('N/A') }}
                                        &bull; 
                                        <span>{{ __('Requested on ') }}{{ $request->created_at->format('M d, Y') }}</span>
                                    </div>
                                    
                                    <div class="p-3 bg-light rounded-3 text-secondary" style="font-size: 0.92rem; line-height: 1.6; white-space: pre-wrap;">
                                        <strong>{{ __('Introduction / Goals:') }}</strong><br>
                                        {{ $request->message }}
                                    </div>
                                </div>

                                {{-- Status Update Controls --}}
                                @if($displayStatus === 'Pending')
                                    <div class="d-flex gap-2 align-self-start align-self-md-center mt-2 mt-md-0">
                                        <form action="{{ route('mentorships.status.update', $request) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Accepted">
                                            <button type="submit" class="btn btn-success btn-sm px-3 py-2 fw-semibold" style="border-radius: 8px;" title="{{ __('Accept mentorship request') }}">
                                                {{ __('Accept') }}
                                            </button>
                                        </form>

                                        <form action="{{ route('mentorships.status.update', $request) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Rejected">
                                            <button type="submit" class="btn btn-outline-danger btn-sm px-3 py-2 fw-semibold" style="border-radius: 8px;" title="{{ __('Reject mentorship request') }}">
                                                {{ __('Reject') }}
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination Links --}}
                @if ($requests->hasPages())
                    <nav class="d-flex justify-content-center" aria-label="{{ __('Incoming requests pagination') }}">
                        {{ $requests->links() }}
                    </nav>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>
