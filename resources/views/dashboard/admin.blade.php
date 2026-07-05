{{-- Admin Dashboard View (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Admin Dashboard & Analytics') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        {{-- Welcome Banner --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
            <div class="card-body p-4 p-md-5 text-white">
                <h3 class="fw-bold mb-2">{{ __('Welcome, Admin!') }}</h3>
                <p class="mb-4 text-white-50 small">{{ __('This is the administrative control panel. Access granted to verify alumni, manage knowledge posts, monitor community discussions, and check platform analytics.') }}</p>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="mb-5">
            <h4 class="fw-bold text-dark mb-3">{{ __('Quick Actions') }}</h4>
            <div class="row g-3">
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('admin.verifications.index') }}" class="btn btn-outline-indigo w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #312e81; border-color: #312e81;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span class="small">{{ __('Verify Alumni') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline-indigo w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #312e81; border-color: #312e81;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="small">{{ __('Manage Jobs') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('events.index') }}" class="btn btn-outline-indigo w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #312e81; border-color: #312e81;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="small">{{ __('Manage Events') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('admin.knowledge.index') }}" class="btn btn-outline-indigo w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #312e81; border-color: #312e81;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span class="small">{{ __('Manage Knowledge') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('admin.discussions.index') }}" class="btn btn-outline-indigo w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #312e81; border-color: #312e81;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span class="small">{{ __('Manage Topics') }}</span>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('alumni.index') }}" class="btn btn-outline-indigo w-100 py-3 fw-semibold text-decoration-none d-flex flex-column align-items-center justify-content-center gap-2 rounded-4 border-2" style="color: #312e81; border-color: #312e81;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="small">{{ __('Manage Users') }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- KPI Cards --}}
        <div class="mb-5">
            <h4 class="fw-bold text-dark mb-3">{{ __('Platform KPIs') }}</h4>
            <div class="row g-3">
                <div class="col-6 col-md-4 col-lg-2.4">
                    <div class="card border shadow-sm rounded-4 p-3 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1" style="font-size: 0.75rem;">{{ __('Total Users') }}</div>
                        <h5 class="h3 fw-bold text-dark mb-0">{{ $kpis['total_users_count'] }}</h5>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <div class="card border shadow-sm rounded-4 p-3 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1" style="font-size: 0.75rem;">{{ __('Students') }}</div>
                        <h5 class="h3 fw-bold text-dark mb-0">{{ $kpis['students_count'] }}</h5>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <div class="card border shadow-sm rounded-4 p-3 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1" style="font-size: 0.75rem;">{{ __('Verified Alumni') }}</div>
                        <h5 class="h3 fw-bold text-dark mb-0">{{ $kpis['verified_alumni_count'] }}</h5>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <div class="card border shadow-sm rounded-4 p-3 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1" style="font-size: 0.75rem;">{{ __('Job Posts') }}</div>
                        <h5 class="h3 fw-bold text-dark mb-0">{{ $kpis['jobs_count'] }}</h5>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <div class="card border shadow-sm rounded-4 p-3 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1" style="font-size: 0.75rem;">{{ __('Job Applications') }}</div>
                        <h5 class="h3 fw-bold text-dark mb-0">{{ $kpis['job_applications_count'] }}</h5>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <div class="card border shadow-sm rounded-4 p-3 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1" style="font-size: 0.75rem;">{{ __('Events') }}</div>
                        <h5 class="h3 fw-bold text-dark mb-0">{{ $kpis['events_count'] }}</h5>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <div class="card border shadow-sm rounded-4 p-3 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1" style="font-size: 0.75rem;">{{ __('Registrations') }}</div>
                        <h5 class="h3 fw-bold text-dark mb-0">{{ $kpis['event_registrations_count'] }}</h5>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <div class="card border shadow-sm rounded-4 p-3 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1" style="font-size: 0.75rem;">{{ __('Knowledge Posts') }}</div>
                        <h5 class="h3 fw-bold text-dark mb-0">{{ $kpis['knowledge_posts_count'] }}</h5>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <div class="card border shadow-sm rounded-4 p-3 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1" style="font-size: 0.75rem;">{{ __('Discussions') }}</div>
                        <h5 class="h3 fw-bold text-dark mb-0">{{ $kpis['discussions_count'] }}</h5>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2.4">
                    <div class="card border shadow-sm rounded-4 p-3 text-center bg-white h-100">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1" style="font-size: 0.75rem;">{{ __('Mentorship Requests') }}</div>
                        <h5 class="h3 fw-bold text-dark mb-0">{{ $kpis['mentorship_requests_count'] }}</h5>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Section --}}
        <div class="mb-5">
            <h4 class="fw-bold text-dark mb-3">{{ __('Analytics Charts') }}</h4>
            <div class="row g-4">
                {{-- Alumni by Department --}}
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 bg-white p-4">
                        <h5 class="fw-bold text-dark mb-3 small text-uppercase">{{ __('Alumni by Department') }}</h5>
                        <div style="height: 250px;">
                            <canvas id="chartDept"></canvas>
                        </div>
                    </div>
                </div>

                {{-- Alumni by Graduation Batch --}}
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 bg-white p-4">
                        <h5 class="fw-bold text-dark mb-3 small text-uppercase">{{ __('Alumni by Graduation Batch') }}</h5>
                        <div style="height: 250px;">
                            <canvas id="chartBatch"></canvas>
                        </div>
                    </div>
                </div>

                {{-- Jobs by Status --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card border shadow-sm rounded-4 bg-white p-4">
                        <h5 class="fw-bold text-dark mb-3 small text-uppercase text-center">{{ __('Jobs Status') }}</h5>
                        <div style="height: 200px;">
                            <canvas id="chartJobs"></canvas>
                        </div>
                    </div>
                </div>

                {{-- Events Overview --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card border shadow-sm rounded-4 bg-white p-4">
                        <h5 class="fw-bold text-dark mb-3 small text-uppercase text-center">{{ __('Events Status') }}</h5>
                        <div style="height: 200px;">
                            <canvas id="chartEvents"></canvas>
                        </div>
                    </div>
                </div>

                {{-- Knowledge Category --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card border shadow-sm rounded-4 bg-white p-4">
                        <h5 class="fw-bold text-dark mb-3 small text-uppercase text-center">{{ __('Knowledge Categories') }}</h5>
                        <div style="height: 200px;">
                            <canvas id="chartKnowledge"></canvas>
                        </div>
                    </div>
                </div>

                {{-- Mentorship Status --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card border shadow-sm rounded-4 bg-white p-4">
                        <h5 class="fw-bold text-dark mb-3 small text-uppercase text-center">{{ __('Mentorship Status') }}</h5>
                        <div style="height: 200px;">
                            <canvas id="chartMentorship"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Activities --}}
        <div>
            <h4 class="fw-bold text-dark mb-3">{{ __('Recent Activities') }}</h4>
            <div class="row g-4">
                {{-- Newest Users --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Newest Users') }}</h5>
                        </div>
                        <div class="card-body p-3">
                            @if($newestUsers->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($newestUsers as $u)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <span class="fw-semibold text-dark small d-block">{{ $u->name }}</span>
                                            <span class="text-muted d-block" style="font-size: 0.75rem;">{{ $u->email }} • {{ $u->created_at->diffForHumans() }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Newest Jobs --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Newest Jobs') }}</h5>
                        </div>
                        <div class="card-body p-3">
                            @if($newestJobs->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($newestJobs as $j)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <span class="fw-semibold text-dark small d-block">{{ $j->title }}</span>
                                            <span class="text-muted d-block" style="font-size: 0.75rem;">{{ $j->company }} • By: {{ $j->user?->name ?: __('System') }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Newest Events --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Newest Events') }}</h5>
                        </div>
                        <div class="card-body p-3">
                            @if($newestEvents->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($newestEvents as $e)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <span class="fw-semibold text-dark small d-block">{{ $e->title }}</span>
                                            <span class="text-muted d-block" style="font-size: 0.75rem;">{{ $e->venue }} • By: {{ $e->user?->name ?: __('System') }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Newest Discussions --}}
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Newest Discussions') }}</h5>
                        </div>
                        <div class="card-body p-3">
                            @if($newestDiscussions->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($newestDiscussions as $d)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <span class="fw-semibold text-dark small d-block">{{ $d->title }}</span>
                                            <span class="text-muted d-block" style="font-size: 0.75rem;">Category: {{ $d->category }} • By: {{ $d->user?->name ?: __('System') }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Newest Knowledge Posts --}}
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 bg-white h-100">
                        <div class="card-header bg-light border-0 py-3 rounded-top-4">
                            <h5 class="fw-bold text-dark mb-0 small text-uppercase">{{ __('Newest Knowledge Posts') }}</h5>
                        </div>
                        <div class="card-body p-3">
                            @if($newestKnowledgePosts->isEmpty())
                                <div class="text-secondary small py-2">{{ __('No records found.') }}</div>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach($newestKnowledgePosts as $kp)
                                        <li class="list-group-item px-0 py-2 border-0 border-bottom">
                                            <span class="fw-semibold text-dark small d-block">{{ $kp->title }}</span>
                                            <span class="text-muted d-block" style="font-size: 0.75rem;">Category: {{ $kp->category }} • By: {{ $kp->user?->name ?: __('System') }}</span>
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

    {{-- Chart.js Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Chart 1: Alumni by Department (Bar)
            const deptLabels = @json($alumniByDeptChart['labels']);
            const deptCounts = @json($alumniByDeptChart['counts']);
            if (deptLabels.length > 0) {
                new Chart(document.getElementById('chartDept').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: deptLabels,
                        datasets: [{
                            label: 'Alumni Count',
                            data: deptCounts,
                            backgroundColor: '#3b82f6',
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } }
                    }
                });
            } else {
                document.getElementById('chartDept').outerHTML = '<p class="text-muted small">No data available.</p>';
            }

            // Chart 2: Alumni by Graduation Batch (Bar)
            const batchLabels = @json($alumniByBatchChart['labels']);
            const batchCounts = @json($alumniByBatchChart['counts']);
            if (batchLabels.length > 0) {
                new Chart(document.getElementById('chartBatch').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: batchLabels,
                        datasets: [{
                            label: 'Alumni Count',
                            data: batchCounts,
                            backgroundColor: '#10b981',
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } }
                    }
                });
            } else {
                document.getElementById('chartBatch').outerHTML = '<p class="text-muted small">No data available.</p>';
            }

            // Chart 3: Jobs Status (Pie)
            const jobLabels = @json($jobsByStatusChart['labels']);
            const jobCounts = @json($jobsByStatusChart['counts']);
            if (jobLabels.length > 0) {
                new Chart(document.getElementById('chartJobs').getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: jobLabels,
                        datasets: [{
                            data: jobCounts,
                            backgroundColor: ['#f59e0b', '#10b981', '#ef4444', '#6366f1']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            } else {
                document.getElementById('chartJobs').outerHTML = '<p class="text-muted small">No data available.</p>';
            }

            // Chart 4: Events Status (Pie)
            const eventLabels = @json($eventsOverviewChart['labels']);
            const eventCounts = @json($eventsOverviewChart['counts']);
            if (eventLabels.length > 0) {
                new Chart(document.getElementById('chartEvents').getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: eventLabels,
                        datasets: [{
                            data: eventCounts,
                            backgroundColor: ['#6366f1', '#10b981', '#ef4444']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            } else {
                document.getElementById('chartEvents').outerHTML = '<p class="text-muted small">No data available.</p>';
            }

            // Chart 5: Knowledge Categories (Pie)
            const knowledgeLabels = @json($knowledgeByCatChart['labels']);
            const knowledgeCounts = @json($knowledgeByCatChart['counts']);
            if (knowledgeLabels.length > 0) {
                new Chart(document.getElementById('chartKnowledge').getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: knowledgeLabels,
                        datasets: [{
                            data: knowledgeCounts,
                            backgroundColor: ['#ec4899', '#8b5cf6', '#06b6d4', '#f59e0b', '#3b82f6']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            } else {
                document.getElementById('chartKnowledge').outerHTML = '<p class="text-muted small">No data available.</p>';
            }

            // Chart 6: Mentorship Status (Pie)
            const mentorshipLabels = @json($mentorshipByStatusChart['labels']);
            const mentorshipCounts = @json($mentorshipByStatusChart['counts']);
            if (mentorshipLabels.length > 0) {
                new Chart(document.getElementById('chartMentorship').getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: mentorshipLabels,
                        datasets: [{
                            data: mentorshipCounts,
                            backgroundColor: ['#f59e0b', '#10b981', '#ef4444']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            } else {
                document.getElementById('chartMentorship').outerHTML = '<p class="text-muted small">No data available.</p>';
            }
        });
    </script>
</x-app-layout>
