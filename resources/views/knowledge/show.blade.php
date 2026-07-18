{{-- Knowledge Post Details Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Article Details') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Read full insights shared by KUET alumni.') }}</p>
            </div>
            <a href="{{ route('knowledge.index') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Back to Knowledge Hub') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">

                {{-- Post Card --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
                    {{-- Banner Thumbnail --}}
                    <div style="height: 300px; background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                        @if($post->thumbnail)
                            <img src="{{ Storage::disk('public')->url($post->thumbnail) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div class="text-white fw-bold fs-4 tracking-wide text-uppercase" style="opacity: 0.85;">
                                {{ __('KUET Knowledge Hub') }}
                            </div>
                        @endif
                    </div>

                    <div class="card-body p-4 p-md-5">
                        {{-- Category Badge --}}
                        <div class="mb-3">
                            <span class="badge badge-green px-3 py-1.5 rounded-pill fw-semibold small">
                                {{ $post->category }}
                            </span>
                        </div>

                        {{-- Title --}}
                        <h1 class="h2 fw-bold text-dark mb-3" style="line-height: 1.3;">
                            {{ $post->title }}
                        </h1>

                        {{-- Author and Date --}}
                        <div class="text-secondary small d-flex align-items-center gap-3 mb-4 pb-4 border-bottom" style="border-bottom: 1px solid #f1f5f9 !important;">
                            <div>
                                {{ __('Published by: ') }}
                                <span class="fw-semibold text-brand">{{ $post->user?->name ?: __('KUET Alumni Network') }}</span>
                            </div>
                            <div class="text-muted">&bull;</div>
                            <div>
                                {{ $post->created_at->format('F d, Y \a\t h:i A') }}
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="text-secondary" style="font-size: 1.025rem; line-height: 1.8; white-space: pre-wrap;">
                            {!! nl2br(e($post->content)) !!}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
