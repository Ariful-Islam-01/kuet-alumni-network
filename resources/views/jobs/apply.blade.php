{{-- Job Application Form Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Apply for Job') }}
        </h1>
    </x-slot>

    {{-- Layout Container --}}
    <div class="container py-5">
        <div class="card shadow-sm border-0 rounded-4 mx-auto" style="max-width: 650px;">
            <div class="card-body p-4 p-md-5">
                {{-- Job details summary --}}
                <div class="bg-light p-3 rounded-3 mb-4">
                    <h2 class="h6 fw-bold text-dark mb-1">{{ $job->title }}</h2>
                    <p class="text-secondary mb-0 small">{{ $job->company }} &bull; {{ $job->location ?: __('Remote/Specified') }}</p>
                </div>

                {{-- Form submission form --}}
                <form action="{{ route('jobs.apply.store', $job) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Cover Letter textarea --}}
                    <div class="mb-3">
                        <label for="cover_letter" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Cover Letter') }} <span class="text-danger">*</span></label>
                        <textarea name="cover_letter" id="cover_letter" class="form-control @error('cover_letter') is-invalid @enderror" rows="6" placeholder="{{ __('Introduce yourself and describe why you are a good fit for this role...') }}" style="border-radius: 8px; border: 1px solid #cbd5e1;" required>{{ old('cover_letter') }}</textarea>
                        @error('cover_letter')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Resume file input (PDF only, max 2MB) --}}
                    <div class="mb-4">
                        <label for="resume" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Resume (PDF)') }} <span class="text-danger">*</span></label>
                        <input type="file" name="resume" id="resume" class="form-control @error('resume') is-invalid @enderror" style="border-radius: 8px; border: 1px solid #cbd5e1;" accept=".pdf" required>
                        <div class="form-text text-muted small mt-1">{{ __('Please upload your resume in PDF format (maximum size: 2 MB).') }}</div>
                        @error('resume')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex gap-2 justify-content-end pt-3 border-top" style="border-top: 1px solid #e2e8f0 !important;">
                        <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-secondary px-4 py-2 small fw-semibold" style="border-radius: 8px;">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 small fw-semibold" style="border-radius: 8px;">
                            {{ __('Submit Application') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
