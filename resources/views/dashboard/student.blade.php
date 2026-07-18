{{-- Student Dashboard — MSD-12 Premium UI --}}
<x-app-layout>
<div class="container-fluid px-4 px-lg-5 py-4">

    {{-- ── Welcome Banner ── --}}
    <div class="dash-banner mb-4" style="background:linear-gradient(135deg,#16a34a 0%,#15803d 100%);">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="banner-badge">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 7l9-5-9-5-9 5 9 5z"/>
                    </svg>
                    Student
                </div>
                <h2>Welcome back, {{ auth()->user()->name }}!</h2>
                <p>Access your student panel, search job openings, explore the directory, and connect with KUET alumni.</p>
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
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="stat-label">Applications</div>
                    <div class="stat-value">{{ $stats['applied_jobs_count'] }}</div>
                    <div class="stat-sub">Job submissions</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="stat-label">Events</div>
                    <div class="stat-value">{{ $stats['registered_events_count'] }}</div>
                    <div class="stat-sub">Registrations</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="stat-label">Mentorships</div>
                    <div class="stat-value">{{ $stats['mentorship_requests_count'] }}</div>
                    <div class="stat-sub">Requests sent</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <div>
                    <div class="stat-label">Discussions</div>
                    <div class="stat-value">{{ $stats['my_discussions_count'] }}</div>
                    <div class="stat-sub">Topics started</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Main content + sidebar ── --}}
    <div class="row g-4">
        {{-- Left: Quick Actions + Recent Activity --}}
        <div class="col-12 col-lg-8">

            {{-- Quick Actions --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="section-title mb-3">Quick Actions</div>
                    <div class="row g-3">
                        <div class="col-6 col-sm-3">
                            <a href="{{ route('jobs.index') }}" class="qa-tile">
                                <div class="qa-icon">
                                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <span>Browse Jobs</span>
                            </a>
                        </div>
                        <div class="col-6 col-sm-3">
                            <a href="{{ route('alumni.index') }}" class="qa-tile">
                                <div class="qa-icon">
                                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <span>Find Alumni</span>
                            </a>
                        </div>
                        <div class="col-6 col-sm-3">
                            <a href="{{ route('events.index') }}" class="qa-tile">
                                <div class="qa-icon">
                                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <span>Explore Events</span>
                            </a>
                        </div>
                        <div class="col-6 col-sm-3">
                            <a href="{{ route('knowledge.index') }}" class="qa-tile">
                                <div class="qa-icon">
                                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <span>Knowledge Hub</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Job Applications --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Recent Job Applications</div>
                        <a href="{{ route('applications.my') }}" class="text-decoration-none" style="font-size:.82rem;font-weight:600;color:#16a34a;">View All</a>
                    </div>
                    @if($recentJobApplications->isEmpty())
                        <p class="text-muted" style="font-size:.875rem;">No records found.</p>
                    @else
                        @foreach($recentJobApplications as $app)
                            <div class="activity-item">
                                <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                     style="width:38px;height:38px;background:#f1f5f9;font-size:.8rem;font-weight:700;color:#475569;">
                                    {{ strtoupper(substr($app->job?->title ?? 'J', 0, 1)) }}
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $app->job?->title ?? 'Unknown Job' }}</div>
                                    <div style="font-size:.78rem;color:#94a3b8;">{{ $app->created_at->diffForHumans() }}</div>
                                </div>
                                <span class="badge badge-gray rounded-pill px-2 py-1" style="font-size:.73rem;text-transform:capitalize;">{{ $app->status }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Event Registrations --}}
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Event Registrations</div>
                        <a href="{{ route('registrations.my') }}" class="text-decoration-none" style="font-size:.82rem;font-weight:600;color:#16a34a;">View All</a>
                    </div>
                    @if($recentEventRegistrations->isEmpty())
                        <p class="text-muted" style="font-size:.875rem;">No records found.</p>
                    @else
                        @foreach($recentEventRegistrations as $reg)
                            <div class="activity-item">
                                <div class="activity-dot"></div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $reg->event?->title ?? 'Unknown Event' }}</div>
                                    <div style="font-size:.78rem;color:#94a3b8;">{{ $reg->created_at->diffForHumans() }}</div>
                                </div>
                                <span class="badge badge-green rounded-pill px-2 py-1" style="font-size:.73rem;">Registered</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Sidebar --}}
        <div class="col-12 col-lg-4">

            {{-- My Discussions --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">My Discussions</div>
                        <a href="{{ route('discussions.my') }}" class="text-decoration-none" style="font-size:.82rem;font-weight:600;color:#16a34a;">View All</a>
                    </div>
                    @if($recentDiscussions->isEmpty())
                        <p class="text-muted mb-0" style="font-size:.875rem;">No records found.</p>
                    @else
                        @foreach($recentDiscussions as $disc)
                            <div class="activity-item">
                                <div class="activity-dot" style="background:#3b82f6;"></div>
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
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">My Knowledge Posts</div>
                        <a href="{{ route('knowledge.my') }}" class="text-decoration-none" style="font-size:.82rem;font-weight:600;color:#16a34a;">View All</a>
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
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Platform Stats (overview) --}}
            <div class="card" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-color:#bbf7d0;">
                <div class="card-body p-4">
                    <div class="section-title mb-3" style="color:#15803d;">Platform Highlights</div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="font-size:.82rem;color:#166534;">Alumni Members</span>
                        <span style="font-size:.82rem;font-weight:700;color:#15803d;">15K+</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="font-size:.82rem;color:#166534;">Job Listings</span>
                        <span style="font-size:.82rem;font-weight:700;color:#15803d;">1.2K+</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="font-size:.82rem;color:#166534;">Active Events</span>
                        <span style="font-size:.82rem;font-weight:700;color:#15803d;">50+</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="font-size:.82rem;color:#166534;">Knowledge Articles</span>
                        <span style="font-size:.82rem;font-weight:700;color:#15803d;">800+</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
