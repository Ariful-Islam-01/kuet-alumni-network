{{-- Bootstrap 5 Navigation Header View (Locked Navigation Hierarchy) --}}
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top" style="box-shadow:0 1px 4px rgba(0,0,0,.06); padding-top:.6rem; padding-bottom:.6rem;">
    <div class="container-fluid px-lg-4">
        <!-- Logo & Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ auth()->check() ? route('dashboard') : url('/') }}">
            <x-application-logo style="height: 36px; width: auto;" />
            <span class="fw-bold fs-6 mb-0" style="color:#0f172a; letter-spacing:-.01em;">KUET <span style="color:#16a34a;">Alumni</span></span>
        </a>

        <!-- Hamburger for Mobile Toggle -->
        <button class="navbar-toggler border-0 shadow-none p-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarNav" aria-controls="mainNavbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbarNav">
            @guest
                {{-- GUEST NAVIGATION --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 fw-medium {{ request()->is('/') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ url('/') }}">
                            {{ __('Home') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 fw-medium {{ request()->is('about') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ url('/#about') }}">
                            {{ __('About') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('alumni.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('alumni.index') }}">
                            {{ __('Alumni Directory') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('jobs.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('jobs.index') }}">
                            {{ __('Job Board') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('events.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('events.index') }}">
                            {{ __('Events') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('knowledge.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('knowledge.index') }}">
                            {{ __('Knowledge Hub') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('discussions.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('discussions.index') }}">
                            {{ __('Discussions') }}
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 ms-auto mt-2 mt-lg-0">
                    <a href="{{ route('login') }}" class="btn btn-sm fw-semibold px-3" style="border:1.5px solid #16a34a; color:#16a34a; border-radius:8px; transition:all .2s;" onmouseover="this.style.background='#16a34a';this.style.color='#fff';" onmouseout="this.style.background='';this.style.color='#16a34a';">
                        {{ __('Login') }}
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-sm fw-semibold px-3 text-white" style="background:#16a34a; border-color:#16a34a; border-radius:8px; transition:all .2s;" onmouseover="this.style.background='#15803d';" onmouseout="this.style.background='#16a34a';">
                            {{ __('Register') }}
                        </a>
                    @endif
                </div>
            @else
                {{-- AUTHENTICATED NAVIGATION --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">

                    @if(auth()->user()->isAdmin())
                        {{-- ================= ADMIN NAVIGATION ================= --}}

                        {{-- Dashboard --}}
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="{{ route('dashboard') }}">
                                {{ __('Dashboard') }}
                            </a>
                        </li>

                        {{-- Users Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('alumni.*') || request()->routeIs('admin.verifications.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="adminUsersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Users') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="adminUsersDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('alumni.index') ? 'active fw-semibold' : '' }}" href="{{ route('alumni.index') }}">
                                        {{ __('Alumni Directory') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('admin.verifications.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.verifications.index') }}">
                                        {{ __('Alumni Verifications') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Career Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('jobs.*') || request()->routeIs('applications.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="adminCareerDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Career') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="adminCareerDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('jobs.index') ? 'active fw-semibold' : '' }}" href="{{ route('jobs.index') }}">
                                        {{ __('Job Board') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('jobs.create') ? 'active fw-semibold' : '' }}" href="{{ route('jobs.create') }}">
                                        {{ __('Post a Job') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('jobs.my-jobs') ? 'active fw-semibold' : '' }}" href="{{ route('jobs.my-jobs') }}">
                                        {{ __('My Job Listings') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Events Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('events.*') || request()->routeIs('registrations.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="adminEventsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Events') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="adminEventsDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('events.index') ? 'active fw-semibold' : '' }}" href="{{ route('events.index') }}">
                                        {{ __('All Events') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('events.create') ? 'active fw-semibold' : '' }}" href="{{ route('events.create') }}">
                                        {{ __('Create Event') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('events.my') ? 'active fw-semibold' : '' }}" href="{{ route('events.my') }}">
                                        {{ __('My Events') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3" href="{{ route('events.my') }}">
                                        {{ __('Event Participants') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Knowledge Hub Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('knowledge.*') || request()->routeIs('admin.knowledge.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="adminKnowledgeDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Knowledge Hub') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="adminKnowledgeDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('knowledge.index') ? 'active fw-semibold' : '' }}" href="{{ route('knowledge.index') }}">
                                        {{ __('Knowledge Hub') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('admin.knowledge.index') ? 'active fw-semibold' : '' }}" href="{{ route('admin.knowledge.index') }}">
                                        {{ __('Manage Knowledge') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Discussions Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('discussions.*') || request()->routeIs('admin.discussions.*') || request()->routeIs('admin.replies.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="adminDiscussionsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Discussions') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="adminDiscussionsDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('discussions.index') ? 'active fw-semibold' : '' }}" href="{{ route('discussions.index') }}">
                                        {{ __('Discussions') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('admin.discussions.index') ? 'active fw-semibold' : '' }}" href="{{ route('admin.discussions.index') }}">
                                        {{ __('Manage Discussions') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('admin.replies.index') ? 'active fw-semibold' : '' }}" href="{{ route('admin.replies.index') }}">
                                        {{ __('Manage Replies') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Notifications --}}
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('notifications.index') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="{{ route('notifications.index') }}">
                                {{ __('Notifications') }}
                                @php
                                    $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
                                @endphp
                                <span id="unread-notifications-badge" class="badge rounded-pill bg-danger ms-1 {{ $unreadCount > 0 ? '' : 'd-none' }}">
                                    {{ $unreadCount }}
                                </span>
                            </a>
                        </li>

                    @elseif(auth()->user()->isAlumni() && auth()->user()->isVerified())
                        {{-- ================= VERIFIED ALUMNI NAVIGATION ================= --}}

                        {{-- Dashboard --}}
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('dashboard') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="{{ route('dashboard') }}">
                                {{ __('Dashboard') }}
                            </a>
                        </li>

                        {{-- Alumni Directory --}}
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('alumni.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="{{ route('alumni.index') }}">
                                {{ __('Alumni Directory') }}
                            </a>
                        </li>

                        {{-- Career Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('jobs.*') || request()->routeIs('mentorships.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="alumniCareerDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Career') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="alumniCareerDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('jobs.index') ? 'active fw-semibold' : '' }}" href="{{ route('jobs.index') }}">
                                        {{ __('Job Board') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('jobs.create') ? 'active fw-semibold' : '' }}" href="{{ route('jobs.create') }}">
                                        {{ __('Post a Job') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('jobs.my-jobs') ? 'active fw-semibold' : '' }}" href="{{ route('jobs.my-jobs') }}">
                                        {{ __('My Job Listings') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('mentorships.incoming') ? 'active fw-semibold' : '' }}" href="{{ route('mentorships.incoming') }}">
                                        {{ __('Mentorship Requests') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('mentorships.mentees') ? 'active fw-semibold' : '' }}" href="{{ route('mentorships.mentees') }}">
                                        {{ __('Active Mentees') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Events Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('events.*') || request()->routeIs('registrations.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="alumniEventsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Events') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="alumniEventsDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('events.index') ? 'active fw-semibold' : '' }}" href="{{ route('events.index') }}">
                                        {{ __('All Events') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('events.create') ? 'active fw-semibold' : '' }}" href="{{ route('events.create') }}">
                                        {{ __('Create Event') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('events.my') ? 'active fw-semibold' : '' }}" href="{{ route('events.my') }}">
                                        {{ __('My Events') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('registrations.my') ? 'active fw-semibold' : '' }}" href="{{ route('registrations.my') }}">
                                        {{ __('My Registrations') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Knowledge Hub Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('knowledge.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="alumniKnowledgeDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Knowledge Hub') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="alumniKnowledgeDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('knowledge.index') ? 'active fw-semibold' : '' }}" href="{{ route('knowledge.index') }}">
                                        {{ __('Knowledge Hub') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('knowledge.my') ? 'active fw-semibold' : '' }}" href="{{ route('knowledge.my') }}">
                                        {{ __('My Knowledge Articles') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Discussions Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('discussions.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="alumniDiscussionsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Discussions') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="alumniDiscussionsDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('discussions.index') ? 'active fw-semibold' : '' }}" href="{{ route('discussions.index') }}">
                                        {{ __('Discussions') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('discussions.my') ? 'active fw-semibold' : '' }}" href="{{ route('discussions.my') }}">
                                        {{ __('My Discussions') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Notifications --}}
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('notifications.index') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="{{ route('notifications.index') }}">
                                {{ __('Notifications') }}
                                @php
                                    $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
                                @endphp
                                <span id="unread-notifications-badge" class="badge rounded-pill bg-danger ms-1 {{ $unreadCount > 0 ? '' : 'd-none' }}">
                                    {{ $unreadCount }}
                                </span>
                            </a>
                        </li>

                    @else
                        {{-- ================= STUDENT NAVIGATION (OR UNVERIFIED ALUMNI) ================= --}}

                        {{-- Dashboard --}}
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('dashboard') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="{{ route('dashboard') }}">
                                {{ __('Dashboard') }}
                            </a>
                        </li>

                        {{-- Alumni Directory --}}
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('alumni.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="{{ route('alumni.index') }}">
                                {{ __('Alumni Directory') }}
                            </a>
                        </li>

                        {{-- Career Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('jobs.*') || request()->routeIs('applications.*') || request()->routeIs('mentorships.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="studentCareerDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Career') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="studentCareerDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('jobs.index') ? 'active fw-semibold' : '' }}" href="{{ route('jobs.index') }}">
                                        {{ __('Job Board') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('applications.my') ? 'active fw-semibold' : '' }}" href="{{ route('applications.my') }}">
                                        {{ __('My Applications') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('mentorships.my') ? 'active fw-semibold' : '' }}" href="{{ route('mentorships.my') }}">
                                        {{ __('My Mentorships') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Events Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('events.*') || request()->routeIs('registrations.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="studentEventsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Events') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="studentEventsDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('events.index') ? 'active fw-semibold' : '' }}" href="{{ route('events.index') }}">
                                        {{ __('All Events') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('registrations.my') ? 'active fw-semibold' : '' }}" href="{{ route('registrations.my') }}">
                                        {{ __('My Registrations') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Knowledge Hub --}}
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('knowledge.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="{{ route('knowledge.index') }}">
                                {{ __('Knowledge Hub') }}
                            </a>
                        </li>

                        {{-- Discussions Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 py-2 fw-medium {{ request()->routeIs('discussions.*') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="#" id="studentDiscussionsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('Discussions') }}
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="studentDiscussionsDropdown">
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('discussions.index') ? 'active fw-semibold' : '' }}" href="{{ route('discussions.index') }}">
                                        {{ __('Discussions') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 px-3 {{ request()->routeIs('discussions.my') ? 'active fw-semibold' : '' }}" href="{{ route('discussions.my') }}">
                                        {{ __('My Discussions') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Notifications --}}
                        <li class="nav-item">
                            <a class="nav-link px-3 py-2 fw-medium {{ request()->routeIs('notifications.index') ? 'active text-primary fw-bold' : 'text-secondary' }}" href="{{ route('notifications.index') }}">
                                {{ __('Notifications') }}
                                @php
                                    $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
                                @endphp
                                <span id="unread-notifications-badge" class="badge rounded-pill bg-danger ms-1 {{ $unreadCount > 0 ? '' : 'd-none' }}">
                                    {{ $unreadCount }}
                                </span>
                            </a>
                        </li>
                    @endif
                </ul>

                {{-- Account Dropdown (User Profile & Logout) --}}
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold d-flex align-items-center gap-2 py-2 px-2 rounded-3" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color:#0f172a;">
                            <span class="avatar-circle fw-bold rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:32px; height:32px; font-size:.82rem; background:#dcfce7; color:#16a34a;">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="d-none d-lg-inline" style="font-size:.875rem;">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2 mt-1" aria-labelledby="accountDropdown">
                            <li class="px-3 py-2 border-bottom mb-1 bg-light-subtle">
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 180px;">{{ Auth::user()->name }}</div>
                                <div class="text-muted small text-capitalize" style="font-size: 0.75rem;">{{ Auth::user()->role }}</div>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 px-3 d-flex align-items-center gap-2 {{ request()->routeIs('profile.show') ? 'active' : '' }}" href="{{ route('profile.show') }}">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    {{ __('View Profile') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 px-3 d-flex align-items-center gap-2 {{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    {{ __('Edit Profile') }}
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 px-3 text-danger d-flex align-items-center gap-2 fw-medium">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        {{ __('Logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            @endguest
        </div>
    </div>
</nav>

<style>
    /* Nav-link base */
    .navbar .nav-link {
        font-size: .875rem;
        font-weight: 500;
        color: #475569;
        padding: .4rem .65rem !important;
        border-radius: 6px;
        transition: color .15s, background .15s;
    }
    .navbar .nav-link:hover { color: #16a34a; background: #f0fdf4; }
    .navbar .nav-link.active,
    .navbar .nav-link.text-primary,
    .navbar .nav-link.fw-bold.text-primary { color: #16a34a !important; font-weight: 600; }

    /* Dropdown items */
    .navbar .dropdown-item { font-size: .875rem; color: #374151; }
    .navbar .dropdown-item:hover,
    .navbar .dropdown-item:focus { background: #f0fdf4; color: #16a34a; }
    .navbar .dropdown-item.active,
    .navbar .dropdown-item.fw-semibold { color: #16a34a; background: #f0fdf4; }
</style>
