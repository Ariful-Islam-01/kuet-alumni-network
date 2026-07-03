{{-- Edit Discussion Reply Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Edit Discussion Reply') }}
        </h1>
    </x-slot>

    <div class="container py-5">
        <div class="card shadow-sm border-0 rounded-4 mx-auto" style="max-width: 700px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="h5 fw-bold text-dark mb-4 border-bottom pb-2">{{ __('Edit Reply Content') }}</h2>

                <form action="{{ route('replies.update', $reply) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    {{-- Reply Content --}}
                    <div class="mb-4">
                        <label for="content" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Reply Content') }} <span class="text-danger">*</span></label>
                        <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" rows="6" placeholder="{{ __('Type your reply here...') }}" required style="border-radius: 8px;">{{ old('content', $reply->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Controls --}}
                    <div class="d-flex gap-2 justify-content-end pt-3 border-top mt-4" style="border-top: 1px solid #e2e8f0 !important;">
                        <a href="{{ route('discussions.show', $reply->discussion_id) }}" class="btn btn-outline-secondary px-4 py-2 fw-semibold" style="border-radius: 8px;">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="border-radius: 8px;">
                            {{ __('Update Reply') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
