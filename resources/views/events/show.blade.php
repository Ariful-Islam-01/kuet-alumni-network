{{-- Event Details Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Event Details') }}
        </h2>
    </x-slot>

    {{-- Page Styles --}}
    <style>
        .details-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .details-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }
        .details-banner {
            height: 320px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        .details-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .banner-placeholder {
            color: rgba(255, 255, 255, 0.6);
            font-weight: 700;
            font-size: 1.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e1b4b;
            border-bottom: 2px solid #e0e7ff;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
        .meta-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .meta-value {
            font-size: 1rem;
            color: #1e293b;
            font-weight: 500;
        }
    </style>

    <div class="container py-5">
        <div class="details-container">

            {{-- Back Navigation --}}
            <div class="mb-4">
                <a href="{{ route('events.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-medium border-0 px-3 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('Back to Events') }}
                </a>
            </div>

            {{-- Event Details Card --}}
            <div class="details-card">
                {{-- Event Banner Image --}}
                <div class="details-banner">
                    @if($event->banner_image)
                        <img src="{{ Storage::disk('public')->url($event->banner_image) }}" alt="{{ $event->title }}">
                    @else
                        <div class="banner-placeholder">
                            {{ __('KUET Alumni Network') }}
                        </div>
                    @endif
                </div>

                <div class="card-body p-4 p-md-5">
                    {{-- Title and Status Badge --}}
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <h1 class="h3 fw-bold text-dark mb-0">{{ $event->title }}</h1>
                        <div>
                            @if($event->status === 'Upcoming')
                                <span class="badge bg-success px-3 py-2 fw-semibold rounded-pill">{{ __('Upcoming') }}</span>
                            @elseif($event->status === 'Completed')
                                <span class="badge bg-secondary px-3 py-2 fw-semibold rounded-pill">{{ __('Completed') }}</span>
                            @else
                                <span class="badge bg-danger px-3 py-2 fw-semibold rounded-pill">{{ __('Cancelled') }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="mb-5">
                        <h3 class="section-title">{{ __('Event Description') }}</h3>
                        <div class="p-3 bg-light rounded-3 text-secondary" style="font-size: 0.98rem; line-height: 1.6; white-space: pre-wrap;">{{ $event->description }}</div>
                    </div>

                    {{-- Event Metadata --}}
                    <div class="row mb-4">
                        {{-- Logistical Details --}}
                        <div class="col-12 col-md-6 mb-4 mb-md-0">
                            <h3 class="section-title">{{ __('Logistics') }}</h3>
                            
                            <div class="mb-3">
                                <div class="meta-label">{{ __('Venue') }}</div>
                                <div class="meta-value">{{ $event->venue }}</div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="meta-label">{{ __('Event Date') }}</div>
                                <div class="meta-value">{{ $event->event_date->format('F d, Y \a\t h:i A') }}</div>
                            </div>

                            <div class="mb-3">
                                <div class="meta-label">{{ __('Organizer') }}</div>
                                <div class="meta-value">{{ $event->user?->name ?: __('System Admin') }}</div>
                            </div>
                        </div>

                        {{-- Parameters / Deadline Details --}}
                        <div class="col-12 col-md-6">
                            <h3 class="section-title">{{ __('Registration Details') }}</h3>
                            
                            <div class="mb-3">
                                <div class="meta-label">{{ __('Capacity') }}</div>
                                <div class="meta-value">{{ $event->capacity }} {{ __('seats') }}</div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="meta-label">{{ __('Registration Deadline') }}</div>
                                <div class="meta-value">{{ $event->registration_deadline->format('F d, Y \a\t h:i A') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
