{{-- Create Knowledge Post Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Publish Article') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Share insights, interview experiences, and technical guides.') }}</p>
            </div>
            <a href="{{ route('knowledge.index') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Cancel & Back') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5">
                    <h2 class="h5 fw-bold text-dark mb-4 border-bottom pb-3">{{ __('Article Details') }}</h2>

                    <form action="{{ route('knowledge.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Title --}}
                        <div class="mb-4">
                            <label for="title" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Article Title') }} <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="{{ __('Enter a clear, descriptive title...') }}" required style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Category & Status --}}
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="category" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Category') }} <span class="text-danger">*</span></label>
                                <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                                    <option value="" disabled selected>{{ __('Select a category') }}</option>
                                    <option value="Career" {{ old('category') === 'Career' ? 'selected' : '' }}>{{ __('Career') }}</option>
                                    <option value="Interview" {{ old('category') === 'Interview' ? 'selected' : '' }}>{{ __('Interview') }}</option>
                                    <option value="Success Story" {{ old('category') === 'Success Story' ? 'selected' : '' }}>{{ __('Success Story') }}</option>
                                    <option value="University Notice" {{ old('category') === 'University Notice' ? 'selected' : '' }}>{{ __('University Notice') }}</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="status" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Status') }} <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                                    <option value="Published" {{ old('status', 'Published') === 'Published' ? 'selected' : '' }}>{{ __('Published') }}</option>
                                    <option value="Draft" {{ old('status') === 'Draft' ? 'selected' : '' }}>{{ __('Draft') }}</option>
                                    <option value="Archived" {{ old('status') === 'Archived' ? 'selected' : '' }}>{{ __('Archived') }}</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="mb-4">
                            <label for="content" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Article Content') }} <span class="text-danger">*</span></label>
                            <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" rows="8" placeholder="{{ __('Write your article details, key insights, and recommendations here...') }}" required style="border-radius: 8px; border: 1.5px solid #e2e8f0;">{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Thumbnail --}}
                        <div class="mb-4">
                            <label for="thumbnail" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Thumbnail Image') }}</label>
                            <input type="file" name="thumbnail" id="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror" accept="image/*" style="border-radius: 8px; border: 1.5px solid #e2e8f0;">
                            <div class="form-text text-muted small mt-1">{{ __('Optional image upload for article cover.') }}</div>
                            @error('thumbnail')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Controls --}}
                        <div class="d-flex gap-3 justify-content-end pt-3 border-top">
                            <a href="{{ route('knowledge.my') }}" class="btn btn-light border fw-semibold px-4 py-2 text-secondary" style="border-radius: 8px;">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-brand fw-semibold px-4 py-2" style="border-radius: 8px;">
                                {{ __('Publish Article') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
