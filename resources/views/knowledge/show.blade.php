{{-- Knowledge Post Details Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Post Details') }}
        </h2>
    </x-slot>

    {{-- Page Styles --}}
    <style>
        .details-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .details-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }
        .details-banner {
            height: 350px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        .details-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .banner-placeholder {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 700;
            font-size: 1.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-align: center;
        }
        .post-body {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #334155;
            white-space: pre-wrap;
        }
    </style>

    <div class="container py-5">
        <div class="details-container">

            {{-- Back Navigation --}}
            <div class="mb-4">
                <a href="{{ route('knowledge.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-medium border-0 px-3 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('Back to Knowledge Hub') }}
                </a>
            </div>

            {{-- Post Card --}}
            <div class="details-card">
                {{-- Banner Thumbnail --}}
                <div class="details-banner">
                    @if($post->thumbnail)
                        <img src="{{ Storage::disk('public')->url($post->thumbnail) }}" alt="{{ $post->title }}">
                    @else
                        <div class="banner-placeholder">
                            {{ __('KUET Knowledge Hub') }}
                        </div>
                    @endif
                </div>

                <div class="card-body p-4 p-md-5">
                    {{-- Category Badge --}}
                    <div class="mb-3">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 rounded-pill fw-semibold small">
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
                            <span class="fw-semibold text-dark">{{ $post->user?->name ?: __('KUET Alumni Network') }}</span>
                        </div>
                        <div class="text-muted">|</div>
                        <div>
                            {{ $post->created_at->format('F d, Y \a\t h:i A') }}
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="post-body">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
