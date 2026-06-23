{{-- Mentorship Request Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Request Mentorship') }}
        </h1>
    </x-slot>

    {{-- Request Form Container --}}
    <div class="container py-5">
        <div class="card shadow-sm border-0 rounded-4 mx-auto" style="max-width: 650px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="h5 fw-bold text-dark mb-4 border-bottom pb-2">{{ __('Mentorship Request') }}</h2>

                {{-- Mentor Details Panel --}}
                <div class="bg-light p-3 rounded-3 mb-4">
                    <div class="fw-bold text-dark mb-1">{{ $mentor->name }}</div>
                    <div class="text-secondary small">
                        <div><strong>{{ __('Department: ') }}</strong>{{ $profile->department ?: __('Not Specified') }}</div>
                        @if($profile->company || $profile->designation)
                            <div><strong>{{ __('Work: ') }}</strong>{{ $profile->designation ?: __('Staff') }} {{ __('at ') }} {{ $profile->company ?: __('Not Specified') }}</div>
                        @endif
                    </div>
                </div>

                {{-- Request form --}}
                <form action="{{ route('mentorships.store', $mentor) }}" method="POST">
                    @csrf

                    {{-- Message --}}
                    <div class="mb-4">
                        <label for="message" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Introduction / Mentorship Goals') }} <span class="text-danger">*</span></label>
                        <textarea name="message" id="message" class="form-control @error('message') is-invalid @enderror" rows="6" placeholder="{{ __('Introduce yourself, mention your goals, and describe why you would like this alumni to mentor you...') }}" maxlength="1000" style="border-radius: 8px; border: 1px solid #cbd5e1;" required>{{ old('message') }}</textarea>
                        <div class="form-text text-muted small mt-1">{{ __('Please describe your request (maximum 1000 characters).') }}</div>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Form Controls --}}
                    <div class="d-flex gap-2 justify-content-end pt-3 border-top" style="border-top: 1px solid #e2e8f0 !important;">
                        <a href="{{ route('alumni.show', $mentor) }}" class="btn btn-outline-secondary px-4 py-2 small fw-semibold" style="border-radius: 8px;">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 small fw-semibold" style="border-radius: 8px;">
                            {{ __('Submit Request') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
