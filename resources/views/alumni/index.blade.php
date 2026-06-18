{{-- Alumni Directory Index View (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Alumni Directory') }}
        </h2>
    </x-slot>

    {{-- Page Styles --}}
    <style>
        .directory-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .alumni-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }
        .alumni-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        }
        .alumni-avatar {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #e0e7ff;
            background-color: #ffffff;
        }
        .info-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .info-value {
            font-size: 0.9rem;
            color: #334155;
            font-weight: 500;
        }
        .badge-verified {
            background-color: #10b981;
            color: #ffffff;
            font-size: 0.75rem;
            padding: 5px 10px;
            border-radius: 50px;
            font-weight: 500;
            display: inline-block;
        }
    </style>

    <div class="container py-5">
        <div class="directory-container">

            {{-- Empty State Check --}}
            @if ($alumni->isEmpty())
                <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                    <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <h5 class="fw-bold mb-2">{{ __('No verified alumni found.') }}</h5>
                    <p class="text-muted mb-0 small">{{ __('Please check back later as more profiles get approved.') }}</p>
                </div>
            @else
                {{-- Alumni Grid --}}
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
                    @foreach ($alumni as $user)
                        <div class="col">
                            <div class="alumni-card p-4 d-flex flex-column align-items-center text-center">
                                
                                {{-- Profile Photo --}}
                                <div class="mb-3">
                                    <img src="{{ $user->profile?->profile_photo_url ?? asset('images/default-avatar.png') }}" alt="{{ $user->name }}" class="alumni-avatar">
                                </div>

                                {{-- Name & Verified Status --}}
                                <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                                <div class="mb-3">
                                    <span class="badge-verified">{{ __('Verified Alumni') }}</span>
                                </div>

                                {{-- Academic Details --}}
                                <div class="w-100 border-top pt-3 mt-2">
                                    <div class="mb-2">
                                        <div class="info-label">{{ __('Department') }}</div>
                                        <div class="info-value">
                                            {{ $user->profile?->department ?: __('Not Specified') }}
                                        </div>
                                    </div>
                                    
                                    {{-- Career Details --}}
                                    <div class="mb-2">
                                        <div class="info-label">{{ __('Designation') }}</div>
                                        <div class="info-value">
                                            {{ $user->profile?->designation ?: __('Not Specified') }}
                                        </div>
                                    </div>

                                    <div>
                                        <div class="info-label">{{ __('Company') }}</div>
                                        <div class="info-value text-truncate px-2">
                                            {{ $user->profile?->company ?: __('Not Specified') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 w-100">
                                    <a href="{{ route('alumni.show', $user) }}" class="btn btn-outline-primary btn-sm w-100 py-2 fw-semibold" style="border-radius: 10px;">
                                        {{ __('View Full Profile') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination Links --}}
                @if ($alumni->hasPages())
                    <div class="d-flex justify-content-center">
                        {{ $alumni->links() }}
                    </div>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>
