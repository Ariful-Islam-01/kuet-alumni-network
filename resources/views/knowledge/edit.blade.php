{{-- Edit Knowledge Post Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Edit Knowledge Post') }}
        </h1>
    </x-slot>

    <div class="container py-5">
        <div class="card shadow-sm border-0 rounded-4 mx-auto" style="max-width: 800px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="h5 fw-bold text-dark mb-4 border-bottom pb-2">{{ __('Post Details') }}</h2>

                <form action="{{ route('knowledge.update', $post) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    {{-- Title --}}
                    <div class="mb-4">
                        <label for="title" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Post Title') }} <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $post->title) }}" placeholder="{{ __('Enter a descriptive title') }}" required style="border-radius: 8px;">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Category & Status --}}
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="category" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Category') }} <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required style="border-radius: 8px;">
                                <option value="Career" {{ old('category', $post->category) === 'Career' ? 'selected' : '' }}>{{ __('Career') }}</option>
                                <option value="Interview" {{ old('category', $post->category) === 'Interview' ? 'selected' : '' }}>{{ __('Interview') }}</option>
                                <option value="Success Story" {{ old('category', $post->category) === 'Success Story' ? 'selected' : '' }}>{{ __('Success Story') }}</option>
                                <option value="University Notice" {{ old('category', $post->category) === 'University Notice' ? 'selected' : '' }}>{{ __('University Notice') }}</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="status" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Status') }} <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required style="border-radius: 8px;">
                                <option value="Published" {{ old('status', $post->status) === 'Published' ? 'selected' : '' }}>{{ __('Published') }}</option>
                                <option value="Draft" {{ old('status', $post->status) === 'Draft' ? 'selected' : '' }}>{{ __('Draft') }}</option>
                                <option value="Archived" {{ old('status', $post->status) === 'Archived' ? 'selected' : '' }}>{{ __('Archived') }}</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="mb-4">
                        <label for="content" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Article Content') }} <span class="text-danger">*</span></label>
                        <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" rows="10" placeholder="{{ __('Write your article details here...') }}" required style="border-radius: 8px;">{{ old('content', $post->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Thumbnail --}}
                    <div class="mb-4">
                        <label for="thumbnail" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Post Thumbnail Image') }}</label>
                        <input type="file" name="thumbnail" id="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror" accept="image/*" style="border-radius: 8px;">
                        @if($post->thumbnail)
                            <div class="mt-2 text-muted small">
                                {{ __('Current thumbnail: ') }}
                                <a href="{{ Storage::disk('public')->url($post->thumbnail) }}" target="_blank" class="text-primary">{{ __('View Current') }}</a>
                            </div>
                        @endif
                        <div class="form-text text-muted small mt-1">{{ __('Optional. Allowed formats: JPG, JPEG, PNG, WEBP (Max 2MB).') }}</div>
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Controls --}}
                    <div class="d-flex gap-2 justify-content-end pt-3 border-top mt-4" style="border-top: 1px solid #e2e8f0 !important;">
                        <a href="{{ route('knowledge.my') }}" class="btn btn-outline-secondary px-4 py-2 fw-semibold" style="border-radius: 8px;">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="border-radius: 8px;">
                            {{ __('Update Post') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
