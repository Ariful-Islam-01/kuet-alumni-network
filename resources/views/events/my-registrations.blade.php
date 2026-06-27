{{-- My Event Registrations Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('My Event Registrations') }}
        </h1>
    </x-slot>

    {{-- Page Styles --}}
    <style>
        .registrations-container {
            max-width: 950px;
            margin: 0 auto;
        }
        .registration-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            transition: all 0.2s ease;
        }
        .registration-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 10px 25px rgba(0,0,0,0.04);
        }
        .banner-thumbnail {
            width: 140px;
            height: 140px;
            object-fit: cover;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: center;
        }
    </style>

    <div class="container py-5">
        <div class="registrations-container">
            {{-- Empty registrations check --}}
            @if($registrations->isEmpty())
                <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                    <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                    </svg>
                    <h2 class="h5 fw-bold mb-2 text-dark">{{ __('You are not registered for any events.') }}</h2>
                    <p class="text-muted mb-0 small">{{ __('Explore upcoming events and register to connect with the KUET alumni network.') }}</p>
                </div>
            @else
                {{-- Registrations loop --}}
                <div class="d-flex flex-column gap-4 mb-5">
                    @foreach ($registrations as $registration)
                        @php $event = $registration->event; @endphp
                        <article class="registration-card p-3 p-md-0 d-flex flex-column flex-md-row">
                            {{-- Event Banner Image --}}
                            <div class="d-none d-md-block">
                                @if($event->banner_image)
                                    <img src="{{ Storage::disk('public')->url($event->banner_image) }}" alt="{{ $event->title }}" class="banner-thumbnail">
                                @else
                                    <div class="banner-thumbnail">
                                        {{ __('KUET') }}
                                    </div>
                                @endif
                            </div>

                            {{-- Event Details --}}
                            <div class="p-4 d-flex flex-column justify-content-between flex-grow-1">
                                <div>
                                    <h2 class="h5 fw-bold text-dark mb-2">{{ $event->title }}</h2>
                                    <div class="text-secondary small mb-2">
                                        <span class="fw-semibold text-dark">{{ __('Venue: ') }}</span>{{ $event->venue }}
                                         &bull; 
                                        <span class="fw-semibold text-dark">{{ __('Date: ') }}</span>{{ $event->event_date->format('M d, Y @ h:i A') }}
                                    </div>
                                    <div class="text-secondary small">
                                        <span class="fw-semibold text-dark">{{ __('Organizer: ') }}</span>{{ $event->user?->name ?: __('KUET Alumni Network') }}
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 border-top mt-3" style="border-top: 1px solid #f1f5f9 !important;">
                                    <div class="text-secondary small">
                                        {{ __('Registered on: ') }}<strong>{{ $registration->created_at->format('M d, Y') }}</strong>
                                    </div>
                                    <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-primary fw-semibold px-3 py-1.5" style="border-radius: 8px;">
                                        {{ __('View Event') }}
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination Links --}}
                @if ($registrations->hasPages())
                    <nav class="d-flex justify-content-center" aria-label="{{ __('My registrations pagination') }}">
                        {{ $registrations->links() }}
                    </nav>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
