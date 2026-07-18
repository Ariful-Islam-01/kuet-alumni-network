{{-- Admin Dashboard — MSD-12 Premium UI --}}
<x-app-layout>
<div class="container-fluid px-4 px-lg-5 py-4">

    {{-- ── Welcome Banner ── --}}
    <div class="dash-banner mb-4" style="background:linear-gradient(135deg,#4f46e5 0%,#3730a3 100%);">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="banner-badge">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Administrator
                </div>
                <h2>Dashboard Overview</h2>
                <p>Administrative control panel — verify alumni, manage content, and monitor platform analytics.</p>
            </div>
            <a href="{{ route('admin.verifications.index') }}"
               class="btn btn-sm fw-semibold text-white align-self-start"
               style="background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.3);border-radius:8px;padding:.45rem 1rem;backdrop-filter:blur(4px);">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="me-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
                Verify Alumni
            </a>
        </div>
    </div>

    {{-- ── KPI Cards Row 1 ── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-sm-4 col-lg-2">
            <div class="stat-card text-center" style="border-top:3px solid #4f46e5;">
                <div class="stat-label">Total Users</div>
                <div class="stat-value" style="color:#4f46e5;">{{ $kpis['total_users_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-2">
            <div class="stat-card text-center" style="border-top:3px solid #0284c7;">
                <div class="stat-label">Students</div>
                <div class="stat-value" style="color:#0284c7;">{{ $kpis['students_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-2">
            <div class="stat-card text-center" style="border-top:3px solid #16a34a;">
                <div class="stat-label">Verified Alumni</div>
                <div class="stat-value" style="color:#16a34a;">{{ $kpis['verified_alumni_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-2">
            <div class="stat-card text-center" style="border-top:3px solid #ea580c;">
                <div class="stat-label">Job Posts</div>
                <div class="stat-value" style="color:#ea580c;">{{ $kpis['jobs_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-2">
            <div class="stat-card text-center" style="border-top:3px solid #d97706;">
                <div class="stat-label">Applications</div>
                <div class="stat-value" style="color:#d97706;">{{ $kpis['job_applications_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-2">
            <div class="stat-card text-center" style="border-top:3px solid #7c3aed;">
                <div class="stat-label">Events</div>
                <div class="stat-value" style="color:#7c3aed;">{{ $kpis['events_count'] }}</div>
            </div>
        </div>
    </div>

    {{-- ── KPI Cards Row 2 ── --}}
    <div class="row g-3 mb-5">
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="stat-card text-center" style="border-top:3px solid #0891b2;">
                <div class="stat-label">Registrations</div>
                <div class="stat-value" style="color:#0891b2;">{{ $kpis['event_registrations_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="stat-card text-center" style="border-top:3px solid #c026d3;">
                <div class="stat-label">Knowledge Posts</div>
                <div class="stat-value" style="color:#c026d3;">{{ $kpis['knowledge_posts_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="stat-card text-center" style="border-top:3px solid #059669;">
                <div class="stat-label">Discussions</div>
                <div class="stat-value" style="color:#059669;">{{ $kpis['discussions_count'] }}</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-lg-3">
            <div class="stat-card text-center" style="border-top:3px solid #dc2626;">
                <div class="stat-label">Mentorship Requests</div>
                <div class="stat-value" style="color:#dc2626;">{{ $kpis['mentorship_requests_count'] }}</div>
            </div>
        </div>
    </div>

    {{-- ── Quick Actions ── --}}
    <div class="card mb-5">
        <div class="card-body p-4">
            <div class="section-title mb-3">Quick Actions</div>
            <div class="row g-3">
                <div class="col-6 col-sm-4 col-lg-2">
                    <a href="{{ route('admin.verifications.index') }}" class="qa-tile">
                        <div class="qa-icon" style="background:#ede9fe;color:#7c3aed;">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <span>Verify Alumni</span>
                    </a>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <a href="{{ route('jobs.index') }}" class="qa-tile">
                        <div class="qa-icon" style="background:#ede9fe;color:#7c3aed;">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span>Manage Jobs</span>
                    </a>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <a href="{{ route('events.index') }}" class="qa-tile">
                        <div class="qa-icon" style="background:#ede9fe;color:#7c3aed;">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span>Manage Events</span>
                    </a>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <a href="{{ route('admin.knowledge.index') }}" class="qa-tile">
                        <div class="qa-icon" style="background:#ede9fe;color:#7c3aed;">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <span>Knowledge</span>
                    </a>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <a href="{{ route('admin.discussions.index') }}" class="qa-tile">
                        <div class="qa-icon" style="background:#ede9fe;color:#7c3aed;">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <span>Discussions</span>
                    </a>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <a href="{{ route('alumni.index') }}" class="qa-tile">
                        <div class="qa-icon" style="background:#ede9fe;color:#7c3aed;">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <span>Directory</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Analytics Charts ── --}}
    <div class="section-title mb-3" style="font-size:1.1rem;">Analytics Charts</div>
    <div class="row g-4 mb-5">
        {{-- Alumni by Department --}}
        <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-body p-4">
                    <div class="section-title mb-3">Alumni by Department</div>
                    <div style="height:250px;">
                        <canvas id="chartDept"></canvas>
                    </div>
                </div>
            </div>
        </div>
        {{-- Alumni by Batch --}}
        <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-body p-4">
                    <div class="section-title mb-3">Alumni by Graduation Batch</div>
                    <div style="height:250px;">
                        <canvas id="chartBatch"></canvas>
                    </div>
                </div>
            </div>
        </div>
        {{-- Jobs Status --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body p-4">
                    <div class="section-title mb-3 text-center">Jobs Status</div>
                    <div style="height:200px;"><canvas id="chartJobs"></canvas></div>
                </div>
            </div>
        </div>
        {{-- Events Status --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body p-4">
                    <div class="section-title mb-3 text-center">Events Status</div>
                    <div style="height:200px;"><canvas id="chartEvents"></canvas></div>
                </div>
            </div>
        </div>
        {{-- Knowledge Categories --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body p-4">
                    <div class="section-title mb-3 text-center">Knowledge Categories</div>
                    <div style="height:200px;"><canvas id="chartKnowledge"></canvas></div>
                </div>
            </div>
        </div>
        {{-- Mentorship Status --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body p-4">
                    <div class="section-title mb-3 text-center">Mentorship Status</div>
                    <div style="height:200px;"><canvas id="chartMentorship"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Recent Activity ── --}}
    <div class="section-title mb-3" style="font-size:1.1rem;">Recent Activity</div>
    <div class="row g-4 mb-4">
        {{-- Newest Users --}}
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Newest Users</div>
                        <a href="{{ route('alumni.index') }}" style="font-size:.78rem;color:#4f46e5;font-weight:600;text-decoration:none;">View All</a>
                    </div>
                    @if($newestUsers->isEmpty())
                        <p class="text-muted" style="font-size:.875rem;">No users yet.</p>
                    @else
                        @foreach($newestUsers as $u)
                            <div class="activity-item">
                                <div class="d-flex align-items-center justify-content-center rounded-circle fw-bold flex-shrink-0"
                                     style="width:34px;height:34px;background:#ede9fe;color:#7c3aed;font-size:.78rem;">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $u->name }}</div>
                                    <div style="font-size:.75rem;color:#94a3b8;">{{ $u->email }} · {{ $u->created_at->diffForHumans() }}</div>
                                </div>
                                <span class="badge badge-gray rounded-pill px-2" style="font-size:.7rem;text-transform:capitalize;">{{ $u->role }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- Newest Jobs --}}
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Newest Jobs</div>
                        <a href="{{ route('jobs.index') }}" style="font-size:.78rem;color:#4f46e5;font-weight:600;text-decoration:none;">View All</a>
                    </div>
                    @if($newestJobs->isEmpty())
                        <p class="text-muted" style="font-size:.875rem;">No jobs yet.</p>
                    @else
                        @foreach($newestJobs as $j)
                            <div class="activity-item">
                                <div class="activity-dot" style="background:#ea580c;"></div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $j->title }}</div>
                                    <div style="font-size:.75rem;color:#94a3b8;">{{ $j->company }} · By {{ $j->user?->name ?? 'System' }}</div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- Newest Events --}}
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Newest Events</div>
                        <a href="{{ route('events.index') }}" style="font-size:.78rem;color:#4f46e5;font-weight:600;text-decoration:none;">View All</a>
                    </div>
                    @if($newestEvents->isEmpty())
                        <p class="text-muted" style="font-size:.875rem;">No events yet.</p>
                    @else
                        @foreach($newestEvents as $e)
                            <div class="activity-item">
                                <div class="activity-dot" style="background:#7c3aed;"></div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $e->title }}</div>
                                    <div style="font-size:.75rem;color:#94a3b8;">{{ $e->venue }} · By {{ $e->user?->name ?? 'System' }}</div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- Newest Discussions --}}
        <div class="col-12 col-md-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Newest Discussions</div>
                        <a href="{{ route('admin.discussions.index') }}" style="font-size:.78rem;color:#4f46e5;font-weight:600;text-decoration:none;">Manage</a>
                    </div>
                    @if($newestDiscussions->isEmpty())
                        <p class="text-muted" style="font-size:.875rem;">No discussions yet.</p>
                    @else
                        @foreach($newestDiscussions as $d)
                            <div class="activity-item">
                                <div class="activity-dot" style="background:#059669;"></div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $d->title }}</div>
                                    <div style="font-size:.75rem;color:#94a3b8;">{{ $d->category }} · By {{ $d->user?->name ?? 'System' }}</div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- Newest Knowledge Posts --}}
        <div class="col-12 col-md-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Newest Knowledge Posts</div>
                        <a href="{{ route('admin.knowledge.index') }}" style="font-size:.78rem;color:#4f46e5;font-weight:600;text-decoration:none;">Manage</a>
                    </div>
                    @if($newestKnowledgePosts->isEmpty())
                        <p class="text-muted" style="font-size:.875rem;">No knowledge posts yet.</p>
                    @else
                        @foreach($newestKnowledgePosts as $kp)
                            <div class="activity-item">
                                <div class="activity-dot" style="background:#c026d3;"></div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $kp->title }}</div>
                                    <div style="font-size:.75rem;color:#94a3b8;">{{ $kp->category }} · By {{ $kp->user?->name ?? 'System' }}</div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js Scripts (preserved from original) --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deptLabels = @json($alumniByDeptChart['labels']);
        const deptCounts = @json($alumniByDeptChart['counts']);
        if (deptLabels.length > 0) {
            new Chart(document.getElementById('chartDept').getContext('2d'), {
                type: 'bar',
                data: { labels: deptLabels, datasets: [{ label: 'Alumni Count', data: deptCounts, backgroundColor: '#4f46e5', borderRadius: 6 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } } }
            });
        } else { document.getElementById('chartDept').parentElement.innerHTML = '<p class="text-muted small pt-2">No data available.</p>'; }

        const batchLabels = @json($alumniByBatchChart['labels']);
        const batchCounts = @json($alumniByBatchChart['counts']);
        if (batchLabels.length > 0) {
            new Chart(document.getElementById('chartBatch').getContext('2d'), {
                type: 'bar',
                data: { labels: batchLabels, datasets: [{ label: 'Alumni Count', data: batchCounts, backgroundColor: '#16a34a', borderRadius: 6 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } } }
            });
        } else { document.getElementById('chartBatch').parentElement.innerHTML = '<p class="text-muted small pt-2">No data available.</p>'; }

        const jobLabels = @json($jobsByStatusChart['labels']);
        const jobCounts = @json($jobsByStatusChart['counts']);
        if (jobLabels.length > 0) {
            new Chart(document.getElementById('chartJobs').getContext('2d'), {
                type: 'doughnut',
                data: { labels: jobLabels, datasets: [{ data: jobCounts, backgroundColor: ['#16a34a', '#f59e0b', '#ef4444', '#6366f1'] }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '60%' }
            });
        } else { document.getElementById('chartJobs').parentElement.innerHTML = '<p class="text-muted small pt-2 text-center">No data.</p>'; }

        const eventLabels = @json($eventsOverviewChart['labels']);
        const eventCounts = @json($eventsOverviewChart['counts']);
        if (eventLabels.length > 0) {
            new Chart(document.getElementById('chartEvents').getContext('2d'), {
                type: 'doughnut',
                data: { labels: eventLabels, datasets: [{ data: eventCounts, backgroundColor: ['#7c3aed', '#16a34a', '#ef4444'] }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '60%' }
            });
        } else { document.getElementById('chartEvents').parentElement.innerHTML = '<p class="text-muted small pt-2 text-center">No data.</p>'; }

        const knowledgeLabels = @json($knowledgeByCatChart['labels']);
        const knowledgeCounts = @json($knowledgeByCatChart['counts']);
        if (knowledgeLabels.length > 0) {
            new Chart(document.getElementById('chartKnowledge').getContext('2d'), {
                type: 'doughnut',
                data: { labels: knowledgeLabels, datasets: [{ data: knowledgeCounts, backgroundColor: ['#ec4899', '#8b5cf6', '#06b6d4', '#f59e0b', '#3b82f6'] }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '60%' }
            });
        } else { document.getElementById('chartKnowledge').parentElement.innerHTML = '<p class="text-muted small pt-2 text-center">No data.</p>'; }

        const mentorshipLabels = @json($mentorshipByStatusChart['labels']);
        const mentorshipCounts = @json($mentorshipByStatusChart['counts']);
        if (mentorshipLabels.length > 0) {
            new Chart(document.getElementById('chartMentorship').getContext('2d'), {
                type: 'doughnut',
                data: { labels: mentorshipLabels, datasets: [{ data: mentorshipCounts, backgroundColor: ['#f59e0b', '#16a34a', '#ef4444'] }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '60%' }
            });
        } else { document.getElementById('chartMentorship').parentElement.innerHTML = '<p class="text-muted small pt-2 text-center">No data.</p>'; }
    });
</script>
@endpush
</x-app-layout>
