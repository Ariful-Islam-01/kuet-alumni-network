{{-- Event Participants List Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Event Participants') }}
        </h1>
    </x-slot>

    {{-- Styling --}}
    <style>
        .participants-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .stats-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }
        .table-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }
    </style>

    <div class="container py-5">
        <div class="participants-container">

            {{-- Back Navigation --}}
            <div class="mb-4">
                <a href="{{ route('events.my') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-medium border-0 px-3 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('Back to My Events') }}
                </a>
            </div>

            {{-- Event Summary Panel --}}
            <div class="bg-light p-3 rounded-4 mb-4 border d-flex justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="h5 fw-bold text-dark mb-1">{{ $event->title }}</h2>
                    <div class="text-secondary small">{{ $event->venue }} &bull; {{ $event->event_date->format('M d, Y @ h:i A') }}</div>
                </div>
                <div class="badge bg-primary px-3 py-2 rounded-pill">{{ $event->status }}</div>
            </div>

            {{-- Participant Summary Stats Grid --}}
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="stats-card p-3 text-center">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Total Registrations') }}</div>
                        <div class="h3 fw-bold text-primary mb-0">{{ $totalRegistrations }}</div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="stats-card p-3 text-center">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Capacity') }}</div>
                        <div class="h3 fw-bold text-dark mb-0">{{ $capacity }}</div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="stats-card p-3 text-center">
                        <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Remaining Seats') }}</div>
                        <div class="h3 fw-bold text-success mb-0">{{ $remainingSeats }}</div>
                    </div>
                </div>
            </div>

            {{-- Empty registrations state check --}}
            @if ($registrations->isEmpty())
                <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                    <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No participants registered.') }}</h2>
                    <p class="text-muted mb-0 small">{{ __('Once users register for this event, they will appear here.') }}</p>
                </div>
            @else
                {{-- Participants Table Card --}}
                <div class="table-card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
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
                                            <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded-3">{{ $registrant?->profile?->batch ?: __('N/A') }}</span>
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
</x-app-layout>
