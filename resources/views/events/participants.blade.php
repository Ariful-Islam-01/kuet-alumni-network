{{-- Event Participants List Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Event Participants') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Registered attendee details for ') . $event->title }}</p>
            </div>
            <a href="{{ route('events.my') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Back to My Events') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">

                {{-- Event Summary Panel --}}
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h2 class="h5 fw-bold text-dark mb-1">{{ $event->title }}</h2>
                        <div class="text-secondary small">{{ $event->venue }} &bull; {{ $event->event_date->format('M d, Y @ h:i A') }}</div>
                    </div>
                    <div>
                        <span class="badge badge-green px-3 py-2 rounded-pill fs-6">{{ $event->status }}</span>
                    </div>
                </div>

                {{-- Participant Summary Stats Grid --}}
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white">
                            <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Total Registrations') }}</div>
                            <div class="h3 fw-bold text-brand mb-0">{{ $totalRegistrations }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white">
                            <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Capacity') }}</div>
                            <div class="h3 fw-bold text-dark mb-0">{{ $capacity }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white">
                            <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Remaining Seats') }}</div>
                            <div class="h3 fw-bold text-brand mb-0">{{ $remainingSeats }}</div>
                        </div>
                    </div>
                </div>

                {{-- Empty registrations state check --}}
                @if ($registrations->isEmpty())
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                        <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No participants registered.') }}</h2>
                        <p class="text-muted mb-0 small">{{ __('Once users register for this event, they will appear here.') }}</p>
                    </div>
                @else
                    {{-- Participants Table Card --}}
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase">{{ __('Participant Name') }}</th>
                                        <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Department') }}</th>
                                        <th class="py-3 text-secondary small fw-semibold text-uppercase text-center">{{ __('Batch') }}</th>
                                        <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Email Address') }}</th>
                                        <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase text-end">{{ __('Registration Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($registrations as $registration)
                                        @php $registrant = $registration->user; @endphp
                                        <tr>
                                            <td class="px-4 py-3">
                                                <div class="fw-bold text-dark">{{ $registrant?->name ?: __('Unknown User') }}</div>
                                            </td>
                                            <td class="py-3">
                                                <div class="text-secondary small">{{ $registrant?->profile?->department ?: __('N/A') }}</div>
                                            </td>
                                            <td class="py-3 text-center">
                                                <span class="badge badge-gray px-2.5 py-1.5 rounded-3">{{ $registrant?->profile?->batch ?: __('N/A') }}</span>
                                            </td>
                                            <td class="py-3">
                                                <div class="text-secondary small">{{ $registrant?->email }}</div>
                                            </td>
                                            <td class="px-4 py-3 text-end">
                                                <div class="text-secondary small">{{ $registration->created_at->format('M d, Y') }}</div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Pagination Links --}}
                    @if ($registrations->hasPages())
                        <nav class="d-flex justify-content-center" aria-label="{{ __('Event registrations list pagination') }}">
                            {{ $registrations->links() }}
                        </nav>
                    @endif
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
