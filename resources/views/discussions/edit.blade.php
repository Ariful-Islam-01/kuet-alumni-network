{{-- Edit Discussion Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Edit Discussion') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Update details for ') . $discussion->title }}</p>
            </div>
            <a href="{{ route('discussions.show', $discussion) }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Cancel & Back') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5">
                    <h2 class="h5 fw-bold text-dark mb-4 border-bottom pb-3">{{ __('Edit Discussion Information') }}</h2>

                    <form action="{{ route('discussions.update', $discussion) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        {{-- Title --}}
                        <div class="mb-4">
                            <label for="title" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Discussion Title') }} <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $discussion->title) }}" placeholder="{{ __('Enter a clear topic title') }}" required style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Category & Status --}}
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="category" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Category') }} <span class="text-danger">*</span></label>
                                <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                                    <option value="Career" {{ old('category', $discussion->category) === 'Career' ? 'selected' : '' }}>{{ __('Career') }}</option>
                                    <option value="Higher Studies" {{ old('category', $discussion->category) === 'Higher Studies' ? 'selected' : '' }}>{{ __('Higher Studies') }}</option>
                                    <option value="Programming" {{ old('category', $discussion->category) === 'Programming' ? 'selected' : '' }}>{{ __('Programming') }}</option>
                                    <option value="Internship" {{ old('category', $discussion->category) === 'Internship' ? 'selected' : '' }}>{{ __('Internship') }}</option>
                                    <option value="Campus Life" {{ old('category', $discussion->category) === 'Campus Life' ? 'selected' : '' }}>{{ __('Campus Life') }}</option>
                                    <option value="General" {{ old('category', $discussion->category) === 'General' ? 'selected' : '' }}>{{ __('General') }}</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="status" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Status') }} <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                                    <option value="Open" {{ old('status', $discussion->status) === 'Open' ? 'selected' : '' }}>{{ __('Open') }}</option>
                                    <option value="Closed" {{ old('status', $discussion->status) === 'Closed' ? 'selected' : '' }}>{{ __('Closed') }}</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="mb-4">
                            <label for="content" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Discussion Content') }} <span class="text-danger">*</span></label>
                            <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" rows="8" placeholder="{{ __('Provide detailed background info or questions for discussion...') }}" required style="border-radius: 8px; border: 1.5px solid #e2e8f0;">{{ old('content', $discussion->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Controls --}}
                        <div class="d-flex gap-3 justify-content-end pt-3 border-top">
                            <a href="{{ route('discussions.show', $discussion) }}" class="btn btn-light border fw-semibold px-4 py-2 text-secondary" style="border-radius: 8px;">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-brand fw-semibold px-4 py-2" style="border-radius: 8px;">
                                {{ __('Update Discussion') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
