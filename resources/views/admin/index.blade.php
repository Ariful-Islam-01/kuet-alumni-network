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
                    {{ __('Welcome to the KUET Alumni Network administration portal. Select a module below to manage the platform settings and users.') }}
                </p>
            </div>
        </div>

        <!-- Navigation Cards Grid -->
        <div class="row g-4">
            <!-- 1. Dashboard -->
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border shadow-sm rounded-4 hover-shadow transition-all">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3 text-primary">
                            <!-- Icon -->
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h5 class="fw-bold text-dark card-title mb-2">{{ __('Dashboard') }}</h5>
                        <p class="text-secondary small card-text mb-4">
                            {{ __('Access global statistics, alumni charts, and recent platform-wide user activities.') }}
                        </p>
                        <a href="{{ route('dashboard') }}" class="btn btn-primary mt-auto w-100 fw-semibold rounded-3 py-2">
                            {{ __('Open Dashboard') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. User Management -->
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border shadow-sm rounded-4 hover-shadow transition-all">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3 text-primary">
                            <!-- Icon -->
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h5 class="fw-bold text-dark card-title mb-2">{{ __('User Management') }}</h5>
                        <p class="text-secondary small card-text mb-4">
                            {{ __('Browse and search profiles in the alumni directory and manage network user listings.') }}
                        </p>
                        <a href="{{ route('alumni.index') }}" class="btn btn-primary mt-auto w-100 fw-semibold rounded-3 py-2">
                            {{ __('Manage Users') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. Alumni Verification -->
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border shadow-sm rounded-4 hover-shadow transition-all">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3 text-primary">
                            <!-- Icon -->
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h5 class="fw-bold text-dark card-title mb-2">{{ __('Alumni Verification') }}</h5>
                        <p class="text-secondary small card-text mb-4">
                            {{ __('Review professional registrations and verify or reject alumni accounts.') }}
                        </p>
                        <a href="{{ route('admin.verifications.index') }}" class="btn btn-primary mt-auto w-100 fw-semibold rounded-3 py-2">
                            {{ __('Review Requests') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- 4. Jobs -->
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border shadow-sm rounded-4 hover-shadow transition-all">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3 text-primary">
                            <!-- Icon -->
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h5 class="fw-bold text-dark card-title mb-2">{{ __('Jobs') }}</h5>
                        <p class="text-secondary small card-text mb-4">
                            {{ __('Inspect open positions, review posted career opportunities, and view applicant details.') }}
                        </p>
                        <a href="{{ route('jobs.index') }}" class="btn btn-primary mt-auto w-100 fw-semibold rounded-3 py-2">
                            {{ __('Manage Jobs') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- 5. Events -->
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border shadow-sm rounded-4 hover-shadow transition-all">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3 text-primary">
                            <!-- Icon -->
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h5 class="fw-bold text-dark card-title mb-2">{{ __('Events') }}</h5>
                        <p class="text-secondary small card-text mb-4">
                            {{ __('Coordinate upcoming campus gatherings, manage events schedule, and check participant lists.') }}
                        </p>
                        <a href="{{ route('events.index') }}" class="btn btn-primary mt-auto w-100 fw-semibold rounded-3 py-2">
                            {{ __('Manage Events') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- 6. Knowledge Hub -->
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border shadow-sm rounded-4 hover-shadow transition-all">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3 text-primary">
                            <!-- Icon -->
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h5 class="fw-bold text-dark card-title mb-2">{{ __('Knowledge Hub') }}</h5>
                        <p class="text-secondary small card-text mb-4">
                            {{ __('Moderate articles, publish guidelines, and verify user resources in the Knowledge Hub.') }}
                        </p>
                        <a href="{{ route('admin.knowledge.index') }}" class="btn btn-primary mt-auto w-100 fw-semibold rounded-3 py-2">
                            {{ __('Manage Articles') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- 7. Community Discussions -->
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border shadow-sm rounded-4 hover-shadow transition-all">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3 text-primary">
                            <!-- Icon -->
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                            </svg>
                        </div>
                        <h5 class="fw-bold text-dark card-title mb-2">{{ __('Community Discussions') }}</h5>
                        <p class="text-secondary small card-text mb-4">
                            {{ __('Moderate community discussions, open/close topics, and manage discussion replies.') }}
                        </p>
                        <a href="{{ route('admin.discussions.index') }}" class="btn btn-primary mt-auto w-100 fw-semibold rounded-3 py-2">
                            {{ __('Manage Discussions') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- 8. Notifications -->
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border shadow-sm rounded-4 hover-shadow transition-all">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3 text-primary">
                            <!-- Icon -->
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>
                        <h5 class="fw-bold text-dark card-title mb-2">{{ __('Notifications') }}</h5>
                        <p class="text-secondary small card-text mb-4">
                            {{ __('Access your inbox, mark notifications as read, and check system messages.') }}
                        </p>
                        <a href="{{ route('notifications.index') }}" class="btn btn-primary mt-auto w-100 fw-semibold rounded-3 py-2">
                            {{ __('View Notifications') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hover CSS Styling -->
    <style>
        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.08) !important;
        }
        .transition-all {
            transition: all 0.3s ease;
        }
    </style>
</x-app-layout>
