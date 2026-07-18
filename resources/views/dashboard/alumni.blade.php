{{-- Verified Alumni Dashboard — MSD-12 Premium UI --}}
<x-app-layout>
<div class="container-fluid px-4 px-lg-5 py-4">

    {{-- ── Welcome Banner ── --}}
    <div class="dash-banner mb-4" style="background:linear-gradient(135deg,#1d4ed8 0%,#1e40af 100%);">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="banner-badge">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    Verified Alumni
                </div>
                <h2>Welcome back, {{ auth()->user()->name }}!</h2>
                <p>Manage your job posts, mentor students, organise events, and share knowledge with the community.</p>
            </div>
            <div class="text-end d-none d-md-block" style="opacity:.75;">
                <div style="font-size:.78rem;">Last login</div>
                <div style="font-size:.85rem;font-weight:600;">{{ auth()->user()->updated_at->format('M d, Y') }}</div>
            </div>
        </div>
    </div>

    {{-- ── Stats Row ── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="stat-label">Active Jobs</div>
                    <div class="stat-value">{{ $stats['my_job_posts_count'] }}</div>
                    <div class="stat-sub">Job posts by you</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="stat-label">Events Managed</div>
                    <div class="stat-value">{{ $stats['my_created_events_count'] }}</div>
                    <div class="stat-sub">Events hosted by you</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="stat-label">Active Mentees</div>
                    <div class="stat-value">{{ $stats['mentorship_requests_received_count'] }}</div>
                    <div class="stat-sub">Mentorship requests</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <div class="stat-label">Knowledge Pieces</div>
                    <div class="stat-value">{{ $stats['my_knowledge_posts_count'] }}</div>
                    <div class="stat-sub">Articles shared</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Main content + sidebar ── --}}
    <div class="row g-4">
        {{-- Left: Quick Actions + Job Listings --}}
        <div class="col-12 col-lg-8">

            {{-- Quick Actions --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="section-title mb-3">Quick Actions</div>
                    <div class="row g-3">
                        <div class="col-6 col-sm-3">
                            <a href="{{ route('jobs.create') }}" class="qa-tile">
                                <div class="qa-icon" style="background:#dbeafe;color:#1d4ed8;">
                                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <span>Post a Job</span>
                            </a>
                        </div>
                        <div class="col-6 col-sm-3">
                            <a href="{{ route('events.create') }}" class="qa-tile">
                                <div class="qa-icon" style="background:#dbeafe;color:#1d4ed8;">
                                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <span>Create Event</span>
                            </a>
                        </div>
                        <div class="col-6 col-sm-3">
                            <a href="{{ route('knowledge.create') }}" class="qa-tile">
                                <div class="qa-icon" style="background:#dbeafe;color:#1d4ed8;">
                                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </div>
                                <span>Write Article</span>
                            </a>
                        </div>
                        <div class="col-6 col-sm-3">
                            <a href="{{ route('discussions.index') }}" class="qa-tile">
                                <div class="qa-icon" style="background:#dbeafe;color:#1d4ed8;">
                                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                </div>
                                <span>Discussions</span>
                            </a>
                        </div>
                        <div class="col-6 col-sm-3">
                            <a href="{{ route('mentorships.incoming') }}" class="qa-tile">
                                <div class="qa-icon" style="background:#dbeafe;color:#1d4ed8;">
                                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <span>Mentorship</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Active Job Listings --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">My Job Listings</div>
                        <a href="{{ route('jobs.my-jobs') }}" class="text-decoration-none" style="font-size:.82rem;font-weight:600;color:#1d4ed8;">View All</a>
                    </div>
                    @if($recentJobs->isEmpty())
                        <p class="text-muted" style="font-size:.875rem;">No records found.</p>
                    @else
                        @foreach($recentJobs as $job)
                            <div class="activity-item">
                                <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0 fw-bold"
                                     style="width:38px;height:38px;background:#1d4ed8;color:#fff;font-size:.85rem;">
                                    {{ strtoupper(substr($job->title, 0, 1)) }}
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $job->title }}</div>
                                    <div style="font-size:.78rem;color:#94a3b8;">{{ $job->created_at->diffForHumans() }}</div>
                                </div>
                                <span class="badge rounded-pill px-2 py-1" style="font-size:.73rem;text-transform:capitalize;
                                    background:{{ $job->status === 'active' ? '#dcfce7' : '#f1f5f9' }};
                                    color:{{ $job->status === 'active' ? '#16a34a' : '#475569' }};">
                                    {{ $job->status }}
                                </span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Created Events --}}
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">My Events</div>
                        <a href="{{ route('events.my') }}" class="text-decoration-none" style="font-size:.82rem;font-weight:600;color:#1d4ed8;">View All</a>
                    </div>
                    @if($recentEvents->isEmpty())
                        <p class="text-muted" style="font-size:.875rem;">No records found.</p>
                    @else
                        @foreach($recentEvents as $event)
                            <div class="activity-item">
                                <div class="activity-dot" style="background:#1d4ed8;"></div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $event->title }}</div>
                                    <div style="font-size:.78rem;color:#94a3b8;">{{ $event->created_at->diffForHumans() }}</div>
                                </div>
                                <span class="badge badge-blue rounded-pill px-2 py-1" style="font-size:.73rem;text-transform:capitalize;">{{ $event->status }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Sidebar --}}
        <div class="col-12 col-lg-4">

            {{-- Mentorship Requests --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Mentorship Requests</div>
                        <a href="{{ route('mentorships.incoming') }}" class="text-decoration-none" style="font-size:.82rem;font-weight:600;color:#1d4ed8;">View All</a>
                    </div>
                    @if($recentMentorshipRequests->isEmpty())
                        <p class="text-muted mb-0" style="font-size:.875rem;">No records found.</p>
                    @else
                        @foreach($recentMentorshipRequests as $req)
                            <div class="d-flex align-items-center gap-3 py-2 border-bottom" style="border-color:#f1f5f9!important;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle fw-bold flex-shrink-0"
                                     style="width:36px;height:36px;background:#dbeafe;color:#1d4ed8;font-size:.8rem;">
                                    {{ strtoupper(substr($req->student?->name ?? 'S', 0, 1)) }}
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $req->student?->name ?? 'Unknown Student' }}</div>
                                    <div style="font-size:.75rem;color:#94a3b8;">{{ $req->created_at->diffForHumans() }}</div>
                                </div>
                                <span class="badge badge-amber rounded-pill px-2" style="font-size:.7rem;text-transform:capitalize;">{{ $req->status }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- My Discussions --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">My Discussions</div>
                        <a href="{{ route('discussions.my') }}" class="text-decoration-none" style="font-size:.82rem;font-weight:600;color:#1d4ed8;">View All</a>
                    </div>
                    @if($recentDiscussions->isEmpty())
                        <p class="text-muted mb-0" style="font-size:.875rem;">No records found.</p>
                    @else
                        @foreach($recentDiscussions as $disc)
                            <div class="activity-item">
                                <div class="activity-dot" style="background:#1d4ed8;"></div>
                                <div class="flex-grow-1 min-w-0">
                                    <a href="{{ route('discussions.show', $disc) }}" class="d-block fw-semibold text-truncate text-decoration-none" style="font-size:.875rem;color:#0f172a;">{{ $disc->title }}</a>
                                    <div style="font-size:.78rem;color:#94a3b8;">{{ $disc->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Knowledge Posts --}}
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Knowledge Articles</div>
                        <a href="{{ route('knowledge.my') }}" class="text-decoration-none" style="font-size:.82rem;font-weight:600;color:#1d4ed8;">View All</a>
                    </div>
                    @if($recentKnowledgePosts->isEmpty())
                        <p class="text-muted mb-1" style="font-size:.875rem;">No records found.</p>
                    @else
                        @foreach($recentKnowledgePosts as $post)
                            <div class="activity-item">
                                <div class="activity-dot" style="background:#8b5cf6;"></div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $post->title }}</div>
                                    <div style="font-size:.78rem;color:#94a3b8;">{{ $post->created_at->diffForHumans() }}</div>
                                </div>
                                <span class="badge badge-gray rounded-pill px-2" style="font-size:.7rem;text-transform:capitalize;">{{ $post->status }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
