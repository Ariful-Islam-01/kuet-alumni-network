{{-- My Event Registrations Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('My Event Registrations') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Events you have registered to attend.') }}</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Browse Events') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">

                {{-- Empty registrations check --}}
                @if($registrations->isEmpty())
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                        <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                            </svg>
                        </div>
                        <h2 class="h5 fw-bold mb-2 text-dark">{{ __('You are not registered for any events.') }}</h2>
                        <p class="text-muted mb-0 small">{{ __('Explore upcoming events and register to connect with the KUET alumni network.') }}</p>
                    </div>
                @else
                    {{-- Registrations loop --}}
                    <div class="d-flex flex-column gap-3 mb-4">
                        @foreach ($registrations as $registration)
                            @php $event = $registration->event; @endphp
                            <article class="card card-hover border-0 p-0 shadow-sm bg-white rounded-4 overflow-hidden d-flex flex-column flex-md-row">
                                {{-- Event Banner Image --}}
                                <div class="d-none d-md-block" style="width: 140px; min-height: 140px; background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); flex-shrink: 0;">
                                    @if($event->banner_image)
                                        <img src="{{ Storage::disk('public')->url($event->banner_image) }}" alt="{{ $event->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div class="h-100 d-flex align-items-center justify-content-center text-white fw-bold small text-uppercase opacity-75">
                                            {{ __('KUET') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- Event Details --}}
                                <div class="p-4 d-flex flex-column justify-content-between flex-grow-1">
                                    <div>
                                        <h2 class="h6 fw-bold text-dark mb-2">{{ $event->title }}</h2>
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
                                            {{ __('Registered on: ') }}<strong class="text-brand">{{ $registration->created_at->format('M d, Y') }}</strong>
                                        </div>
                                        <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-brand fw-semibold px-3 py-1.5">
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
    </div>
</x-app-layout>
