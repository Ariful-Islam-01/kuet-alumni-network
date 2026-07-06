{{-- Bootstrap 5 Navigation Header View (Blade Section) --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 shadow-sm">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
            <x-application-logo style="height: 36px; width: auto; fill: currentColor;" class="text-dark" />
        </a>

        <!-- Hamburger for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('dashboard') }}">
                        {{ __('Dashboard') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('alumni.index') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('alumni.index') }}">
                        {{ __('Alumni Directory') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jobs.index') || request()->routeIs('jobs.show') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('jobs.index') }}">
                        {{ __('Job Board') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('events.index') || request()->routeIs('events.show') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('events.index') }}">
                        {{ __('Events') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('knowledge.index') || request()->routeIs('knowledge.show') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('knowledge.index') }}">
                        {{ __('Knowledge Hub') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('discussions.index') || request()->routeIs('discussions.show') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('discussions.index') }}">
                        {{ __('Discussions') }}
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('notifications.index') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('notifications.index') }}">
                            {{ __('Notifications') }}
                            @php
                                $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
                            @endphp
                            @if($unreadCount > 0)
                                <span class="badge rounded-pill bg-danger ms-1">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>
                    </li>
                    @if(auth()->user()->isStudent())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('applications.my') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('applications.my') }}">
                                {{ __('My Applications') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('mentorships.my') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('mentorships.my') }}">
                                {{ __('My Mentorships') }}
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->isAlumni() && auth()->user()->isVerified())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('mentorships.incoming') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('mentorships.incoming') }}">
                                {{ __('Mentorship Requests') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('mentorships.mentees') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('mentorships.mentees') }}">
                                {{ __('Active Mentees') }}
                            </a>
                        </li>
                    @endif
                    @if((auth()->user()->isAlumni() && auth()->user()->isVerified()) || auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('events.my') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('events.my') }}">
                                {{ __('My Events') }}
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.knowledge.index') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('admin.knowledge.index') }}">
                                {{ __('Manage Knowledge') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.discussions.index') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('admin.discussions.index') }}">
                                {{ __('Manage Discussions') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.replies.index') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('admin.replies.index') }}">
                                {{ __('Manage Replies') }}
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->isAlumni() && auth()->user()->isVerified())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('knowledge.my') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('knowledge.my') }}">
                                {{ __('My Knowledge') }}
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->isStudent() || (auth()->user()->isAlumni() && auth()->user()->isVerified()))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('registrations.my') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('registrations.my') }}">
                                {{ __('My Registrations') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('discussions.my') ? 'active fw-bold text-primary' : 'text-secondary' }}" href="{{ route('discussions.my') }}">
                                {{ __('My Discussions') }}
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ms-auto align-items-lg-center">
                @auth
                    <!-- Settings Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold text-dark d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3 mt-2" aria-labelledby="navbarDropdown" style="background-color: #ffffff; border: 1px solid rgba(0,0,0,0.08);">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('profile.show') }}">
                                    <svg class="me-2 text-secondary" width="16" height="16" fill="currentColor" viewBox="0 0 20 20" style="display: inline-block; vertical-align: -2px;">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ __('Profile') }}
                                </a>
                            </li>
                            <li><hr class="dropdown-divider" style="opacity: 0.08;"></li>
                            <li>
                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger fw-medium d-flex align-items-center">
                                        <svg class="me-2 text-danger" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline-block; vertical-align: -2px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        {{ __('Log Out') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary me-2 px-3 py-1.5 fw-semibold" style="border-radius: 8px;">{{ __('Login') }}</a>
                    </li>
                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-primary px-3 py-1.5 fw-semibold" style="border-radius: 8px;">{{ __('Register') }}</a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>
