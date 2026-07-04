{{-- Alumni Dashboard Placeholder View (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Alumni Dashboard') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        {{-- Welcome Banner --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5" style="background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);">
            <div class="card-body p-4 p-md-5 text-white">
                <h3 class="fw-bold mb-2">{{ __('Welcome back, ') }}{{ auth()->user()->name }}!</h3>
                <p class="mb-0 text-white-50 small">{{ __('Access your alumni panel, manage job posts, mentor students, organize events, and share knowledge with the community.') }}</p>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="mb-5">
            <h4 class="fw-bold text-dark mb-3">{{ __('Quick Actions') }}</h4>
            <div class="row g-3">
                <div class="col-6 col-md-4 col-lg-2.4">
                    <a href="{{ route('jobs.create') }}" class="btn btn-outline-primary w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="small">{{ __('Post New Job') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <a href="{{ route('events.create') }}" class="btn btn-outline-primary w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="small">{{ __('Create Event') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <a href="{{ route('knowledge.create') }}" class="btn btn-outline-primary w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span class="small">{{ __('Write Post') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <a href="{{ route('discussions.index') }}" class="btn btn-outline-primary w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span class="small">{{ __('Open Discussions') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <a href="{{ route('mentorships.incoming') }}" class="btn btn-outline-primary w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="small">{{ __('Mentorship Requests') }}</span>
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
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('My Job Posts') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">{{ $stats['my_job_posts_count'] }}</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Job postings submitted by you') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('My Knowledge Posts') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">{{ $stats['my_knowledge_posts_count'] }}</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Shared articles and tutorials') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('My Created Events') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">{{ $stats['my_created_events_count'] }}</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Community events hosted by you') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('Mentorship Requests Received') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">{{ $stats['mentorship_requests_received_count'] }}</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Student connection applications') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('My Discussions') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">{{ $stats['my_discussions_count'] }}</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Started community topics') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Activities --}}
        <div>
            <h4 class="fw-bold text-dark mb-3">{{ __('Recent Activities') }}</h4>
            <div class="row g-4">
                {{-- Job Posts --}}
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Job Posts') }}</h5>
                        </div>
                        <div class="card-body p-4">
                            @if($recentJobs->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($recentJobs as $job)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="fw-semibold text-dark small">{{ $job->title }}</span>
                                                    <span class="text-muted small d-block">{{ $job->created_at->diffForHumans() }}</span>
                                                </div>
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 small rounded-pill">{{ $job->status }}</span>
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
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Knowledge Posts') }}</h5>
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
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 small rounded-pill">{{ $post->status }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Events --}}
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Created Events') }}</h5>
                        </div>
                        <div class="card-body p-4">
                            @if($recentEvents->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($recentEvents as $event)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="fw-semibold text-dark small">{{ $event->title }}</span>
                                                    <span class="text-muted small d-block">{{ $event->created_at->diffForHumans() }}</span>
                                                </div>
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 small rounded-pill">{{ $event->status }}</span>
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

                {{-- Mentorship Requests --}}
                <div class="col-12">
                    <div class="card border shadow-sm rounded-4 bg-white">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Mentorship Requests') }}</h5>
                        </div>
                        <div class="card-body p-4">
                            @if($recentMentorshipRequests->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($recentMentorshipRequests as $req)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="fw-semibold text-dark small">{{ $req->student?->name ?: __('Unknown Student') }}</span>
                                                    <span class="text-muted small d-block">{{ $req->created_at->diffForHumans() }}</span>
                                                </div>
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 small rounded-pill">{{ $req->status }}</span>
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
