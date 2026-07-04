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

        {{-- Statistics Placeholders --}}
        <div class="mb-5">
            <h4 class="fw-bold text-dark mb-3">{{ __('Overview & Statistics') }}</h4>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('Posted Jobs') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">—</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Statistics placeholder') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('Active Mentees') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">—</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Statistics placeholder') }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card border shadow-sm rounded-4 p-4 text-center bg-white">
                        <div class="text-secondary small fw-semibold text-uppercase mb-2">{{ __('My Event Listings') }}</div>
                        <h5 class="h2 fw-bold text-dark mb-0">—</h5>
                        <p class="text-muted small mt-2 mb-0">{{ __('Statistics placeholder') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Placeholders --}}
        <div class="mb-5">
            <h4 class="fw-bold text-dark mb-3">{{ __('Analytics & Charts') }}</h4>
            <div class="card border shadow-sm rounded-4 p-5 bg-white text-center">
                <div class="py-5">
                    <svg class="text-muted mb-3" width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <h5 class="fw-bold text-dark">{{ __('Mentorship Request Trends') }}</h5>
                    <p class="text-muted small mb-0">{{ __('Interactive chart visualizations will be available here.') }}</p>
                </div>
            </div>
        </div>

        {{-- Recent Activities Placeholders --}}
        <div>
            <h4 class="fw-bold text-dark mb-3">{{ __('Recent Activities') }}</h4>
            <div class="card border shadow-sm rounded-4 bg-white p-4">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 py-3 border-0">
                        <div class="text-secondary small">{{ __('No recent activities recorded.') }}</div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
