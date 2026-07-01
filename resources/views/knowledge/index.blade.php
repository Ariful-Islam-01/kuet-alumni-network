{{-- Public Knowledge Listing Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fs-4 fw-bold text-dark mb-0">
                {{ __('Knowledge Hub') }}
            </h1>
            {{-- Quick publish link for verified alumni --}}
            @if(auth()->user()->isAlumni() && auth()->user()->isVerified())
                <a href="{{ route('knowledge.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold px-4 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    {{ __('Publish Post') }}
                </a>
            @endif
        </div>
    </x-slot>

    {{-- Page Styles --}}
    <style>
        .knowledge-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .knowledge-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }
        .thumb-wrapper {
            height: 180px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        .thumb-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .thumb-placeholder {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 700;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .filter-btn {
            border-radius: 20px;
            padding: 6px 18px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
    </style>

    <div class="container py-5">
        {{-- Category Filters --}}
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
            <a href="{{ route('knowledge.index') }}" class="btn filter-btn {{ is_null($selectedCategory) ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ __('All') }}
            </a>
            @foreach(['Career', 'Interview', 'Success Story', 'University Notice'] as $cat)
                <a href="{{ route('knowledge.index', ['category' => $cat]) }}" class="btn filter-btn {{ $selectedCategory === $cat ? 'btn-primary' : 'btn-outline-secondary' }}">
                    {{ __($cat) }}
                </a>
            @endforeach
        </div>

        {{-- Empty Published posts state check --}}
        @if($posts->isEmpty())
            <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No knowledge posts found.') }}</h2>
                <p class="text-muted mb-0 small">{{ __('Please check back later or select a different category filter.') }}</p>
            </div>
        @else
            {{-- Posts Grid --}}
            <div class="row g-4 mb-5">
                @foreach ($posts as $post)
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="knowledge-card h-100 d-flex flex-column">
                            {{-- Post Thumbnail --}}
                            <div class="thumb-wrapper">
                                @if($post->thumbnail)
                                    <img src="{{ Storage::disk('public')->url($post->thumbnail) }}" alt="{{ $post->title }}" class="thumb-image">
                                @else
                                    <div class="thumb-placeholder">
                                        {{ __('KUET Hub') }}
                                    </div>
                                @endif
                            </div>

                            {{-- Card Body --}}
                            <div class="card-body p-4 d-flex flex-column justify-content-between flex-grow-1">
                                <div>
                                    <div class="mb-2">
                                        <span class="badge bg-secondary-subtle text-secondary px-2.5 py-1.5 rounded-3 fw-semibold small">{{ $post->category }}</span>
                                    </div>

                                    <h2 class="h5 fw-bold text-dark mb-2 text-truncate-2" style="line-height: 1.4; height: 2.8rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $post->title }}
                                    </h2>
                                    
                                    {{-- Content Excerpt --}}
                                    <p class="text-secondary small mb-3 text-truncate-3" style="line-height: 1.6; height: 4.8rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ Str::limit(strip_tags($post->content), 150) }}
                                    </p>

                                    {{-- Metadata --}}
                                    <div class="text-secondary small border-top pt-2.5 mb-3 d-flex justify-content-between align-items-center" style="border-top: 1px solid #f1f5f9 !important;">
                                        <span class="fw-medium text-dark">{{ $post->user?->name ?: __('KUET Alumni') }}</span>
                                        <span>{{ $post->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>

                                {{-- Read More Action --}}
                                <a href="{{ route('knowledge.show', $post) }}" class="btn btn-outline-primary w-100 fw-semibold py-2" style="border-radius: 8px;">
                                    {{ __('Read More') }}
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            {{-- Pagination Links --}}
            @if ($posts->hasPages())
                <nav class="d-flex justify-content-center" aria-label="{{ __('Knowledge posts pagination') }}">
                    {{ $posts->links() }}
                </nav>
            @endif
        @endif
    </div>
</x-app-layout>
