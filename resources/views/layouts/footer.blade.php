{{-- Global Footer --}}
<footer class="mt-auto py-5" style="background:#0f172a; color:#94a3b8; font-family:'Inter',sans-serif;">
    <div class="container-fluid px-lg-5">
        <div class="row g-4">

            {{-- Brand column --}}
            <div class="col-12 col-md-4 col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="rounded-2 d-flex align-items-center justify-content-center"
                         style="width:36px;height:36px;background:#16a34a;">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span class="fw-bold text-white" style="font-size:1.1rem;">
                        KUET <span style="color:#16a34a;">Alumni Network</span>
                    </span>
                </div>
                <p class="mb-3" style="font-size:.875rem;line-height:1.7;">
                    Connecting thousands of Khulna University of Engineering &amp; Technology graduates through networking, mentorship, and career opportunities.
                </p>
                <div class="d-flex gap-3">
                    <a href="#" class="footer-social" aria-label="Facebook">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                        </svg>
                    </a>
                    <a href="#" class="footer-social" aria-label="Twitter/X">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>
                    <a href="#" class="footer-social" aria-label="LinkedIn">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="col-6 col-md-2 col-lg-2 offset-lg-1">
                <h6 class="text-white fw-semibold mb-3" style="font-size:.85rem;letter-spacing:.04em;text-transform:uppercase;">Quick Links</h6>
                <ul class="list-unstyled mb-0" style="font-size:.875rem;">
                    <li class="mb-2"><a href="{{ url('/') }}" class="footer-link">Home</a></li>
                    <li class="mb-2"><a href="{{ url('/#about') }}" class="footer-link">About</a></li>
                    <li class="mb-2"><a href="{{ route('events.index') }}" class="footer-link">Events</a></li>
                    <li class="mb-2"><a href="{{ route('jobs.index') }}" class="footer-link">Job Board</a></li>
                </ul>
            </div>

            {{-- Community --}}
            <div class="col-6 col-md-2 col-lg-2">
                <h6 class="text-white fw-semibold mb-3" style="font-size:.85rem;letter-spacing:.04em;text-transform:uppercase;">Community</h6>
                <ul class="list-unstyled mb-0" style="font-size:.875rem;">
                    <li class="mb-2"><a href="{{ route('alumni.index') }}" class="footer-link">Alumni Directory</a></li>
                    <li class="mb-2"><a href="{{ route('discussions.index') }}" class="footer-link">Discussions</a></li>
                    <li class="mb-2"><a href="{{ route('knowledge.index') }}" class="footer-link">Knowledge Hub</a></li>
                </ul>
            </div>

            {{-- Account --}}
            <div class="col-6 col-md-2 col-lg-2">
                <h6 class="text-white fw-semibold mb-3" style="font-size:.85rem;letter-spacing:.04em;text-transform:uppercase;">Account</h6>
                <ul class="list-unstyled mb-0" style="font-size:.875rem;">
                    @auth
                        <li class="mb-2"><a href="{{ route('dashboard') }}" class="footer-link">Dashboard</a></li>
                        <li class="mb-2"><a href="{{ route('profile.show') }}" class="footer-link">Profile</a></li>
                        <li class="mb-2"><a href="{{ route('notifications.index') }}" class="footer-link">Notifications</a></li>
                        <li class="mb-2">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="footer-link bg-transparent border-0 p-0">Sign Out</button>
                            </form>
                        </li>
                    @else
                        <li class="mb-2"><a href="{{ route('login') }}" class="footer-link">Login</a></li>
                        <li class="mb-2"><a href="{{ route('register') }}" class="footer-link">Register</a></li>
                        <li class="mb-2"><a href="{{ url('/#about') }}" class="footer-link">Privacy Policy</a></li>
                    @endauth
                </ul>
            </div>
        </div>

        <hr style="border-color:#1e293b; margin:2rem 0 1.25rem;">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="mb-0" style="font-size:.8rem;">
                &copy; {{ date('Y') }} KUET Alumni Network. All rights reserved.
            </p>
            <p class="mb-0" style="font-size:.8rem;">
                Connecting KUET Engineering Graduates Worldwide
            </p>
        </div>
    </div>
</footer>

<style>
    .footer-link {
        color: #94a3b8;
        text-decoration: none;
        transition: color .15s;
        cursor: pointer;
    }
    .footer-link:hover { color: #16a34a; }
    .footer-social {
        color: #64748b;
        transition: color .15s, transform .15s;
        display: inline-flex;
    }
    .footer-social:hover { color: #16a34a; transform: translateY(-2px); }
</style>
