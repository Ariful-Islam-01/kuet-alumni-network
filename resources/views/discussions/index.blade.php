{{-- Public Discussions Listing Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-1">
                    {{ __('Community Discussions') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Connect with KUET alumni and students through questions, ideas, and knowledge sharing.') }}</p>
            </div>
            @if(auth()->check() && (auth()->user()->isStudent() || (auth()->user()->isAlumni() && auth()->user()->isVerified())))
                <a href="{{ route('discussions.create') }}" class="btn btn-brand d-inline-flex align-items-center gap-2 fw-semibold px-4 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    {{ __('Start Discussion') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        {{-- Category Filter Bar --}}
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <label class="form-label text-secondary fw-semibold small text-uppercase mb-2" style="letter-spacing: 0.5px;">{{ __('Filter by Category') }}</label>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('discussions.index') }}" class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold {{ is_null($selectedCategory) ? 'btn-brand' : 'btn-light border text-secondary' }}">
                    {{ __('All Topics') }}
                </a>
                @foreach(['Career', 'Higher Studies', 'Programming', 'Internship', 'Campus Life', 'General'] as $cat)
                    <a href="{{ route('discussions.index', ['category' => $cat]) }}" class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold {{ $selectedCategory === $cat ? 'btn-brand' : 'btn-light border text-secondary' }}">
                        {{ __($cat) }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Empty discussions state check --}}
        @if($discussions->isEmpty())
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                    </svg>
                </div>
                <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No discussion threads found.') }}</h2>
                <p class="text-muted mb-0 small">{{ __('Please check back later or start a new topic.') }}</p>
            </div>
        @else
            {{-- Discussions List --}}
            <div class="d-flex flex-column gap-3 mb-4">
                @foreach ($discussions as $disc)
                    <article class="card card-hover border-0 p-4 shadow-sm bg-white rounded-4">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <div>
                                <span class="badge badge-green rounded-pill px-3 py-1 mb-2 d-inline-block">{{ $disc->category }}</span>
                                <h2 class="h5 fw-bold mb-1">
                                    <a href="{{ route('discussions.show', $disc) }}" class="text-dark text-decoration-none hover-brand">
                                        {{ $disc->title }}
                                    </a>
                                </h2>
                            </div>
                            <div>
                                @if($disc->status === 'Open')
                                    <span class="badge badge-blue rounded-pill px-3 py-1">{{ __('Open') }}</span>
                                @else
                                    <span class="badge badge-gray rounded-pill px-3 py-1">{{ __('Closed') }}</span>
                                @endif
                            </div>
                        </div>

                        {{-- Metadata --}}
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 text-secondary small border-top pt-3 mt-3" style="border-top: 1px solid #f1f5f9 !important;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold text-brand">{{ $disc->user?->name ?: __('KUET Member') }}</span>
                                <span class="text-muted">•</span>
                                <span>{{ $disc->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <span class="d-inline-flex align-items-center gap-1.5 text-secondary fw-semibold">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    {{ $disc->replies_count }} {{ Str::plural('reply', $disc->replies_count) }}
                                </span>
                                <a href="{{ route('discussions.show', $disc) }}" class="btn btn-sm btn-outline-brand px-3 py-1.5 fw-semibold">
                                    {{ __('View Discussion') }}
                                </a>
                            </div>
                        </div>
                    </article>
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
