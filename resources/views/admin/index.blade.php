{{-- Admin Control Panel Home View (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Admin Control Panel') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <!-- Dashboard Heading Section -->
        <div class="row mb-5">
            <div class="col-12 text-center text-md-start">
                <h1 class="fw-bold text-dark mb-2">{{ __('Administrator Control Panel') }}</h1>
                <p class="text-secondary mb-0">
                    {{ __('Welcome to the KUET Alumni Network administration portal. Review pending requests, recent activities, and platform statistics.') }}
                </p>
            </div>
        </div>

        <!-- 1. Quick Statistics Section -->
        <div class="row g-4 mb-5">
            <!-- Pending Alumni Verifications -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4 text-center text-sm-start">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Pending Verifications') }}</div>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['pending_alumni_count'] }}</h2>
                    </div>
                </div>
            </div>

            <!-- Open Jobs -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4 text-center text-sm-start">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Open Jobs') }}</div>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['open_jobs_count'] }}</h2>
                    </div>
                </div>
            </div>

            <!-- Upcoming Events -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4 text-center text-sm-start">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Upcoming Events') }}</div>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['upcoming_events_count'] }}</h2>
                    </div>
                </div>
            </div>

            <!-- Unread Notifications -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4 text-center text-sm-start">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Unread Notifications') }}</div>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['unread_notifications_count'] }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Quick Actions Panel -->
        <div class="card border shadow-sm rounded-4 p-4 bg-white mb-5">
            <h4 class="fw-bold text-dark mb-4">{{ __('Quick Actions') }}</h4>
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('admin.verifications.index') }}" class="btn btn-outline-primary w-100 rounded-3 py-2.5 fw-semibold text-truncate">
                        {{ __('Alumni Verification') }}
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('alumni.index') }}" class="btn btn-outline-primary w-100 rounded-3 py-2.5 fw-semibold text-truncate">
                        {{ __('User Management') }}
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary w-100 rounded-3 py-2.5 fw-semibold text-truncate">
                        {{ __('Jobs') }}
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('events.index') }}" class="btn btn-outline-primary w-100 rounded-3 py-2.5 fw-semibold text-truncate">
                        {{ __('Events') }}
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('admin.knowledge.index') }}" class="btn btn-outline-primary w-100 rounded-3 py-2.5 fw-semibold text-truncate">
                        {{ __('Knowledge Hub') }}
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('admin.discussions.index') }}" class="btn btn-outline-primary w-100 rounded-3 py-2.5 fw-semibold text-truncate">
                        {{ __('Community Discussions') }}
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('notifications.index') }}" class="btn btn-outline-primary w-100 rounded-3 py-2.5 fw-semibold text-truncate">
                        {{ __('Notifications') }}
                    </a>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary w-100 rounded-3 py-2.5 fw-semibold text-truncate text-white">
                        {{ __('Dashboard') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- 3. Pending Items Lists Grid -->
        <div class="row g-4 mb-5">
            <!-- Pending Alumni Verifications -->
            <div class="col-12 col-lg-4">
                <div class="card border shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0">{{ __('Pending Verifications') }}</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($pendingVerifications as $pAlumni)
                            <div class="list-group-item p-4 border-0 border-bottom d-flex align-items-center justify-content-between">
                                <div class="text-truncate me-3">
                                    <h6 class="fw-bold text-dark text-truncate mb-0">{{ $pAlumni->name }}</h6>
                                    <small class="text-muted text-truncate d-block">{{ $pAlumni->email }}</small>
                                </div>
                                <a href="{{ route('admin.verifications.show', $pAlumni) }}" class="btn btn-light btn-sm rounded-3 border">
                                    {{ __('Inspect') }}
                                </a>
                            </div>
                        @empty
                            <div class="p-5 text-center text-muted small">{{ __('No pending verifications found.') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Pending Mentorship Requests -->
            <div class="col-12 col-lg-4">
                <div class="card border shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0">{{ __('Pending Mentorships') }}</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($pendingMentorships as $mentorship)
                            <div class="list-group-item p-4 border-0 border-bottom">
                                <div class="d-flex justify-content-between mb-1">
                                    <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $mentorship->student->name ?? 'Student' }}</h6>
                                    <span class="badge bg-warning-subtle text-warning text-capitalize rounded-pill px-2 py-0.5 small" style="font-size: 0.7rem;">{{ $mentorship->status }}</span>
                                </div>
                                <p class="text-secondary small text-truncate mb-2">{{ $mentorship->message }}</p>
                                <small class="text-muted d-block text-truncate">{{ __('To:') }} {{ $mentorship->mentor->name ?? 'Mentor' }}</small>
                            </div>
                        @empty
                            <div class="p-5 text-center text-muted small">{{ __('No pending mentorship requests.') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Upcoming Events -->
            <div class="col-12 col-lg-4">
                <div class="card border shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0">{{ __('Upcoming Events') }}</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($upcomingEvents as $evt)
                            <div class="list-group-item p-4 border-0 border-bottom d-flex align-items-center justify-content-between">
                                <div class="text-truncate me-3">
                                    <h6 class="fw-bold text-dark text-truncate mb-0">{{ $evt->title }}</h6>
                                    <small class="text-muted d-block text-truncate">{{ $evt->event_date->format('M d, Y') }} • {{ $evt->venue }}</small>
                                </div>
                                <a href="{{ route('events.show', $evt) }}" class="btn btn-light btn-sm rounded-3 border">
                                    {{ __('View') }}
                                </a>
                            </div>
                        @empty
                            <div class="p-5 text-center text-muted small">{{ __('No upcoming events scheduled.') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Recent Activities Section -->
        <div class="row g-4">
            <!-- Newest Users -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0">{{ __('Newest Users') }}</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($newestUsers as $u)
                            <div class="list-group-item p-4 border-0 border-bottom d-flex align-items-center justify-content-between">
                                <div class="text-truncate me-3">
                                    <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $u->name }}</h6>
                                    <small class="text-muted text-capitalize d-block">{{ $u->role }}</small>
                                </div>
                                <span class="text-muted small text-nowrap">{{ $u->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="p-5 text-center text-muted small">{{ __('No users found.') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Newest Jobs -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0">{{ __('Newest Jobs') }}</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($newestJobs as $j)
                            <div class="list-group-item p-4 border-0 border-bottom d-flex align-items-center justify-content-between">
                                <div class="text-truncate me-3">
                                    <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $j->title }}</h6>
                                    <small class="text-muted d-block text-truncate">{{ $j->company }}</small>
                                </div>
                                <span class="text-muted small text-nowrap">{{ $j->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="p-5 text-center text-muted small">{{ __('No jobs found.') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Newest Events -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0">{{ __('Newest Events') }}</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($newestEvents as $e)
                            <div class="list-group-item p-4 border-0 border-bottom d-flex align-items-center justify-content-between">
                                <div class="text-truncate me-3">
                                    <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $e->title }}</h6>
                                    <small class="text-muted d-block text-truncate">{{ $e->venue }}</small>
                                </div>
                                <span class="text-muted small text-nowrap">{{ $e->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="p-5 text-center text-muted small">{{ __('No events found.') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Newest Knowledge Posts -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0">{{ __('Newest Articles') }}</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($newestKnowledgePosts as $kp)
                            <div class="list-group-item p-4 border-0 border-bottom d-flex align-items-center justify-content-between">
                                <div class="text-truncate me-3">
                                    <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $kp->title }}</h6>
                                    <small class="text-muted d-block text-truncate">{{ $kp->category }}</small>
                                </div>
                                <span class="text-muted small text-nowrap">{{ $kp->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="p-5 text-center text-muted small">{{ __('No articles found.') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
