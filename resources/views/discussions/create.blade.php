{{-- Create Discussion Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Start Discussion') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Ask questions, share ideas, or start meaningful conversations.') }}</p>
            </div>
            <a href="{{ route('discussions.index') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Cancel & Back') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row g-4 justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5">
                    <h2 class="h5 fw-bold text-dark mb-4 border-bottom pb-3">{{ __('Discussion Information') }}</h2>

                    <form action="{{ route('discussions.store') }}" method="POST">
                        @csrf

                        {{-- Title --}}
                        <div class="mb-4">
                            <label for="title" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Discussion Title') }} <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="{{ __('What\'s on your mind? Be descriptive...') }}" required style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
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
                                    <option value="Higher Studies" {{ old('category') === 'Higher Studies' ? 'selected' : '' }}>{{ __('Higher Studies') }}</option>
                                    <option value="Programming" {{ old('category') === 'Programming' ? 'selected' : '' }}>{{ __('Programming') }}</option>
                                    <option value="Internship" {{ old('category') === 'Internship' ? 'selected' : '' }}>{{ __('Internship') }}</option>
                                    <option value="Campus Life" {{ old('category') === 'Campus Life' ? 'selected' : '' }}>{{ __('Campus Life') }}</option>
                                    <option value="General" {{ old('category') === 'General' ? 'selected' : '' }}>{{ __('General') }}</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="status" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Status') }} <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                                    <option value="Open" {{ old('status', 'Open') === 'Open' ? 'selected' : '' }}>{{ __('Open') }}</option>
                                    <option value="Closed" {{ old('status') === 'Closed' ? 'selected' : '' }}>{{ __('Closed') }}</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="mb-4">
                            <label for="content" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Discussion Content') }} <span class="text-danger">*</span></label>
                            <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" rows="8" placeholder="{{ __('Provide detailed background information or questions for discussion...') }}" required style="border-radius: 8px; border: 1.5px solid #e2e8f0;">{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Controls --}}
                        <div class="d-flex gap-3 justify-content-end pt-3 border-top">
                            <a href="{{ route('discussions.my') }}" class="btn btn-light border fw-semibold px-4 py-2 text-secondary" style="border-radius: 8px;">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-brand fw-semibold px-4 py-2" style="border-radius: 8px;">
                                {{ __('Publish Discussion') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Sidebar Discussion Tips (from Stitch UI design) --}}
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h5 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                        <svg width="20" height="20" fill="none" stroke="#16a34a" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        {{ __('Discussion Tips') }}
                    </h5>
                    <ol class="ps-3 text-secondary small mb-0 d-flex flex-column gap-3" style="line-height: 1.6;">
                        <li><strong>{{ __('Clear Title:') }}</strong> {{ __('Ensure your title gives a clear idea of what the discussion is about.') }}</li>
                        <li><strong>{{ __('One Question:') }}</strong> {{ __('Stick to one main topic or question per thread to keep it focused.') }}</li>
                        <li><strong>{{ __('Provide Context:') }}</strong> {{ __('Share background info on why you are asking to get better responses.') }}</li>
                        <li><strong>{{ __('Be Respectful:') }}</strong> {{ __('Maintain a professional, academic, and respectful tone.') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
