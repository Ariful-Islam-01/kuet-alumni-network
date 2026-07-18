{{-- Organizer Managed Events Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('My Events') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Manage events you have organized.') }}</p>
            </div>
            <a href="{{ route('events.create') }}" class="btn btn-brand d-inline-flex align-items-center gap-2 fw-semibold px-4 py-2" style="border-radius: 10px;">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('Create Event') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        {{-- Success Banner Alert --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Empty organizer events check --}}
        @if($events->isEmpty())
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <h2 class="h5 fw-bold mb-2 text-dark">{{ __('You have not created any events yet.') }}</h2>
                <p class="text-muted mb-0 small">{{ __('Click the "Create Event" button above to publish your first event listing.') }}</p>
            </div>
        @else
            {{-- Events Table --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase">{{ __('Event Title') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Venue') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Event Date') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase text-center">{{ __('Capacity') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase text-center">{{ __('Status') }}</th>
                                <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($events as $event)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-dark">{{ $event->title }}</div>
                                    </td>
                                    <td class="py-3">
                                        <div class="text-secondary small">{{ $event->venue }}</div>
                                    </td>
                                    <td class="py-3">
                                        <div class="text-secondary small">{{ $event->event_date->format('M d, Y @ h:i A') }}</div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge badge-gray px-2.5 py-1.5 rounded-3">{{ $event->capacity }}</span>
                                    </td>
                                    <td class="py-3 text-center">
                                        @if($event->status === 'Upcoming')
                                            <span class="badge badge-green px-3 py-1.5 rounded-pill">{{ __('Upcoming') }}</span>
                                        @elseif($event->status === 'Completed')
                                            <span class="badge badge-gray px-3 py-1.5 rounded-pill">{{ __('Completed') }}</span>
                                        @else
                                            <span class="badge badge-red px-3 py-1.5 rounded-pill">{{ __('Cancelled') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-light border text-dark fw-semibold" title="{{ __('View event details') }}">
                                                {{ __('View') }}
                                            </a>
                                            <a href="{{ route('events.participants', $event) }}" class="btn btn-sm btn-outline-brand fw-semibold" title="{{ __('Manage participants') }}">
                                                {{ __('Participants') }}
                                            </a>
                                            <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-light border text-dark fw-semibold" title="{{ __('Edit event details') }}">
                                                {{ __('Edit') }}
                                            </a>
                                            <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this event?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" title="{{ __('Delete event') }}">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination Links --}}
            @if ($events->hasPages())
                <nav class="d-flex justify-content-center" aria-label="{{ __('My events pagination') }}">
                    {{ $events->links() }}
                </nav>
            @endif
        @endif
    </div>
</x-app-layout>
