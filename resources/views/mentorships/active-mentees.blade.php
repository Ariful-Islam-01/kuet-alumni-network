{{-- Active Mentees Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Active Mentees') }}
        </h1>
    </x-slot>

    {{-- Styling --}}
    <style>
        .mentees-container {
            max-width: 950px;
            margin: 0 auto;
        }
        .mentee-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }
    </style>

    <div class="container py-5">
        <div class="mentees-container">

            {{-- Empty active mentees check --}}
            @if ($mentees->isEmpty())
                <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                    <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No active mentees.') }}</h2>
                    <p class="text-muted mb-0 small">{{ __('Once you accept a student\'s mentorship request, they will appear here as your active mentees.') }}</p>
                </div>
            @else
                {{-- Mentees list --}}
                <div class="d-flex flex-column gap-3 mb-5">
                    @foreach ($mentees as $mentee)
                        <article class="mentee-card p-4 shadow-sm bg-white">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                <div>
                                    <h2 class="h5 fw-bold text-dark mb-1">{{ $mentee->student?->name ?: __('Unknown Student') }}</h2>
                                    <div class="text-secondary small">
                                        {{ $mentee->student?->profile?->department ?: __('Dept. Unspecified') }} 
                                        &bull; 
                                        {{ __('Batch ') }}{{ $mentee->student?->profile?->batch ?: __('N/A') }}
                                    </div>
                                </div>
                                <div class="text-secondary small">
                                    <strong>{{ __('Connected on: ') }}</strong>{{ $mentee->updated_at->format('M d, Y') }}
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination Links --}}
                @if ($mentees->hasPages())
                    <nav class="d-flex justify-content-center" aria-label="{{ __('Active mentees pagination') }}">
                        {{ $mentees->links() }}
                    </nav>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>
