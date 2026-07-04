{{-- Student Dashboard Placeholder View (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Student Dashboard') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        {{-- Welcome Banner --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5" style="background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);">
            <div class="card-body p-4 p-md-5 text-white">
                <h3 class="fw-bold mb-2">{{ __('Welcome back, ') }}{{ auth()->user()->name }}!</h3>
                <p class="mb-0 text-white-50 small">{{ __('Access your student panel, search job openings, explore the directory, and connect with KUET alumni.') }}</p>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="mb-5">
            <h4 class="fw-bold text-dark mb-3">{{ __('Quick Actions') }}</h4>
            <div class="row g-3">
                <div class="col-6 col-md-4 col-lg-2.4">
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline-teal w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #0d9488; border-color: #0d9488;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="small">{{ __('Browse Jobs') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <a href="{{ route('events.index') }}" class="btn btn-outline-teal w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #0d9488; border-color: #0d9488;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="small">{{ __('Browse Events') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <a href="{{ route('knowledge.index') }}" class="btn btn-outline-teal w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #0d9488; border-color: #0d9488;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span class="small">{{ __('Knowledge Hub') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <a href="{{ route('discussions.index') }}" class="btn btn-outline-teal w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #0d9488; border-color: #0d9488;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span class="small">{{ __('Discussions') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <a href="{{ route('alumni.index') }}" class="btn btn-outline-teal w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #0d9488; border-color: #0d9488;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="small">{{ __('Find Mentors') }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Statistics --}}
        <div class="mb-5">
            <h4 class="fw-bold text-dark mb-3">{{ __('Overview & Statistics') }}</h4>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('Applied Jobs') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">{{ $stats['applied_jobs_count'] }}</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Job application submissions') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('Registered Events') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">{{ $stats['registered_events_count'] }}</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Upcoming registrations') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('Mentorship Requests') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">{{ $stats['mentorship_requests_count'] }}</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Initiated mentor applications') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('My Discussions') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">{{ $stats['my_discussions_count'] }}</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Started community topics') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('My Knowledge Posts') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">{{ $stats['my_knowledge_posts_count'] }}</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Shared articles (verified alumni only)') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Activities --}}
        <div>
            <h4 class="fw-bold text-dark mb-3">{{ __('Recent Activities') }}</h4>
            <div class="row g-4">
                {{-- Job Applications --}}
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Job Applications') }}</h5>
                        </div>
                        <div class="card-body p-4">
                            @if($recentJobApplications->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($recentJobApplications as $app)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="fw-semibold text-dark small">{{ $app->job?->title ?: __('Unknown Job') }}</span>
                                                    <span class="text-muted small d-block">{{ $app->created_at->diffForHumans() }}</span>
                                                </div>
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 small rounded-pill">{{ $app->status }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Event Registrations --}}
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Event Registrations') }}</h5>
                        </div>
                        <div class="card-body p-4">
                            @if($recentEventRegistrations->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($recentEventRegistrations as $reg)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="fw-semibold text-dark small">{{ $reg->event?->title ?: __('Unknown Event') }}</span>
                                                    <span class="text-muted small d-block">{{ $reg->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Discussions --}}
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('My Discussions') }}</h5>
                        </div>
                        <div class="card-body p-4">
                            @if($recentDiscussions->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($recentDiscussions as $disc)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <a href="{{ route('discussions.show', $disc) }}" class="fw-semibold text-dark small text-decoration-none hover-primary">{{ $disc->title }}</a>
                                                    <span class="text-muted small d-block">{{ $disc->created_at->diffForHumans() }}</span>
                                                </div>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small rounded-pill">{{ $disc->status }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Knowledge Posts --}}
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('My Knowledge Posts') }}</h5>
                        </div>
                        <div class="card-body p-4">
                            @if($recentKnowledgePosts->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($recentKnowledgePosts as $post)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="fw-semibold text-dark small">{{ $post->title }}</span>
                                                    <span class="text-muted small d-block">{{ $post->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
