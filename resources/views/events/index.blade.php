{{-- Public Event Listing Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fs-4 fw-bold text-dark mb-0">
                {{ __('Upcoming Events') }}
            </h1>
            {{-- Quick create link for verified organizers --}}
            @if((auth()->user()->isAlumni() && auth()->user()->isVerified()) || auth()->user()->isAdmin())
                <a href="{{ route('events.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold px-4 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    {{ __('Create Event') }}
                </a>
            @endif
        </div>
    </x-slot>

    {{-- Page Styles --}}
    <style>
        .event-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }
        .banner-wrapper {
            height: 180px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        .banner-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .banner-placeholder {
            color: rgba(255, 255, 255, 0.6);
            font-weight: 700;
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>

    <div class="container py-5">
        {{-- Empty upcoming events check --}}
        @if($events->isEmpty())
            <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No upcoming events scheduled.') }}</h2>
                <p class="text-muted mb-0 small">{{ __('Please check back later for exciting KUET alumni gatherings.') }}</p>
            </div>
        @else
            {{-- Events Grid --}}
            <div class="row g-4 mb-5">
                @foreach ($events as $event)
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="event-card h-100 d-flex flex-column">
                            {{-- Event Banner Image --}}
                            <div class="banner-wrapper">
                                @if($event->banner_image)
                                    <img src="{{ Storage::disk('public')->url($event->banner_image) }}" alt="{{ $event->title }}" class="banner-image">
                                @else
                                    <div class="banner-placeholder">
                                        {{ __('KUET Event') }}
                                    </div>
                                @endif
                            </div>

                            {{-- Event Info Body --}}
                            <div class="card-body p-4 d-flex flex-column justify-content-between flex-grow-1">
                                <div>
                                    <h2 class="h5 fw-bold text-dark mb-2 text-truncate-2" style="line-height: 1.4; height: 2.8rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $event->title }}
                                    </h2>
                                    
                                    {{-- Event metadata info --}}
                                    <div class="text-secondary small mb-3">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="fw-semibold text-dark">{{ __('Venue:') }}</span>
                                            <span>{{ $event->venue }}</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="fw-semibold text-dark">{{ __('Date:') }}</span>
                                            <span>{{ $event->event_date->format('M d, Y @ h:i A') }}</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-semibold text-dark">{{ __('Organizer:') }}</span>
                                            <span>{{ $event->user?->name ?: __('KUET Network') }}</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Controls --}}
                                <div class="d-flex gap-2 pt-3 border-top mt-auto" style="border-top: 1px solid #f1f5f9 !important;">
                                    <a href="{{ route('events.show', $event) }}" class="btn btn-outline-primary btn-sm flex-grow-1 fw-semibold py-2" style="border-radius: 8px;">
                                        {{ __('View Details') }}
                                    </a>
                                    {{-- Registration button placeholder (disabled for registration commit) --}}
                                    <button class="btn btn-primary btn-sm flex-grow-1 fw-semibold py-2" style="border-radius: 8px;" disabled>
                                        {{ __('Register') }}
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            {{-- Pagination Links --}}
            @if ($events->hasPages())
                <nav class="d-flex justify-content-center" aria-label="{{ __('Upcoming events pagination') }}">
                    {{ $events->links() }}
                </nav>
            @endif
        @endif
    </div>
</x-app-layout>
