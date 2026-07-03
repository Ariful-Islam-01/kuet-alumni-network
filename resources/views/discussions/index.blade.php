{{-- Public Discussions Listing Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fs-4 fw-bold text-dark mb-0">
                {{ __('Community Discussions') }}
            </h1>
            {{-- Quick start link for verified alumni or students --}}
            @if(auth()->check() && (auth()->user()->isStudent() || (auth()->user()->isAlumni() && auth()->user()->isVerified())))
                <a href="{{ route('discussions.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold px-4 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    {{ __('Start Discussion') }}
                </a>
            @endif
        </div>
    </x-slot>

    {{-- Page Styles --}}
    <style>
        .discussion-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .discussion-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }
        .filter-btn {
            border-radius: 20px;
            padding: 6px 18px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
    </style>

    <div class="container py-5">
        {{-- Category Filters --}}
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
            <a href="{{ route('discussions.index') }}" class="btn filter-btn {{ is_null($selectedCategory) ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ __('All') }}
            </a>
            @foreach(['Career', 'Higher Studies', 'Programming', 'Internship', 'Campus Life', 'General'] as $cat)
                <a href="{{ route('discussions.index', ['category' => $cat]) }}" class="btn filter-btn {{ $selectedCategory === $cat ? 'btn-primary' : 'btn-outline-secondary' }}">
                    {{ __($cat) }}
                </a>
            @endforeach
        </div>

        {{-- Empty discussions state check --}}
        @if($discussions->isEmpty())
            <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                </svg>
                <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No discussion threads found.') }}</h2>
                <p class="text-muted mb-0 small">{{ __('Please check back later or start a new topic.') }}</p>
            </div>
        @else
            {{-- Discussions List --}}
            <div class="d-flex flex-column gap-3 mb-5">
                @foreach ($discussions as $disc)
                    <div class="discussion-card p-4">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <div>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-3 fw-semibold small mb-2 d-inline-block">{{ $disc->category }}</span>
                                <h2 class="h5 fw-bold mb-1">
                                    <a href="{{ route('discussions.show', $disc) }}" class="text-dark text-decoration-none hover-primary">
                                        {{ $disc->title }}
                                    </a>
                                </h2>
                            </div>
                            <div>
                                @if($disc->status === 'Open')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill">{{ __('Open') }}</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1.5 rounded-pill">{{ __('Closed') }}</span>
                                @endif
                            </div>
                        </div>

                        {{-- Metadata --}}
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 text-secondary small border-top pt-3 mt-3" style="border-top: 1px solid #f1f5f9 !important;">
                            <div>
                                {{ __('By: ') }}
                                <span class="fw-semibold text-dark">{{ $disc->user?->name ?: __('KUET Member') }}</span>
                                <span class="mx-1.5 text-muted">•</span>
                                <span>{{ $disc->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-4">
                                <span class="d-inline-flex align-items-center gap-1.5 text-secondary">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    {{ $disc->replies_count }} {{ Str::plural('reply', $disc->replies_count) }}
                                </span>
                                <a href="{{ route('discussions.show', $disc) }}" class="btn btn-sm btn-outline-primary px-3 py-1.5 fw-semibold" style="border-radius: 8px;">
                                    {{ __('View Discussion') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination Links --}}
            @if ($discussions->hasPages())
                <nav class="d-flex justify-content-center" aria-label="{{ __('Discussions pagination') }}">
                    {{ $discussions->links() }}
                </nav>
            @endif
        @endif
    </div>
</x-app-layout>
