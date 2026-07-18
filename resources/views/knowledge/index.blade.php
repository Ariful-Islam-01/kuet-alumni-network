{{-- Public Knowledge Listing Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-1">
                    {{ __('Knowledge Hub') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Technical insights, career guidance, and success stories shared by KUET alumni.') }}</p>
            </div>
            @if(auth()->user()->isAlumni() && auth()->user()->isVerified())
                <a href="{{ route('knowledge.create') }}" class="btn btn-brand d-inline-flex align-items-center gap-2 fw-semibold px-4 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    {{ __('Publish Post') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        {{-- Search & Category Filter Bar --}}
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-md-6">
                    <label for="knowledge-search" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Live Search Articles') }}</label>
                    <div class="position-relative">
                        <input type="text" id="knowledge-search" class="form-control ps-5" style="border-radius: 10px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('Search articles by title, category, content...') }}">
                        <svg class="position-absolute text-muted" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="left: 14px; top: 12px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Filter Category') }}</label>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('knowledge.index') }}" class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold {{ is_null($selectedCategory) ? 'btn-brand' : 'btn-light border text-secondary' }}">
                            {{ __('All') }}
                        </a>
                        @foreach(['Career', 'Interview', 'Success Story', 'University Notice'] as $cat)
                            <a href="{{ route('knowledge.index', ['category' => $cat]) }}" class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold {{ $selectedCategory === $cat ? 'btn-brand' : 'btn-light border text-secondary' }}">
                                {{ __($cat) }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Results Wrapper Container --}}
        <div id="knowledge-results-wrapper">
            @if($posts->isEmpty())
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                    <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No knowledge posts found.') }}</h2>
                    <p class="text-muted mb-0 small">{{ __('Please check back later or select a different category filter.') }}</p>
                </div>
            @else
                {{-- Posts Grid --}}
                <div class="row g-4 mb-4">
                    @foreach ($posts as $post)
                        <div class="col-12 col-md-6 col-lg-4">
                            <article class="card card-hover border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white d-flex flex-column">
                                {{-- Post Thumbnail --}}
                                <div style="height: 180px; background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                                    @if($post->thumbnail)
                                        <img src="{{ Storage::disk('public')->url($post->thumbnail) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div class="text-white fw-bold fs-6 tracking-wide text-uppercase" style="opacity: 0.85;">
                                            {{ $post->category }}
                                        </div>
                                    @endif
                                </div>

                                {{-- Post Body --}}
                                <div class="card-body p-4 d-flex flex-column justify-content-between flex-grow-1">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="badge badge-green rounded-pill px-3 py-1">{{ $post->category }}</span>
                                        </div>
                                        <h2 class="h5 fw-bold text-dark mb-2 text-truncate-2" style="line-height: 1.4; height: 2.8rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            {{ $post->title }}
                                        </h2>
                                        
                                        <p class="text-secondary small mb-3 text-truncate-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                            {{ Str::limit(strip_tags($post->content), 120) }}
                                        </p>
                                    </div>

                                    <div class="pt-3 border-top mt-auto" style="border-top: 1px solid #f1f5f9 !important;">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <span class="text-muted small">{{ $post->user?->name ?: __('Alumni') }}</span>
                                            <span class="text-muted text-xs">{{ $post->created_at->format('M d, Y') }}</span>
                                        </div>
                                        <a href="{{ route('knowledge.show', $post) }}" class="btn btn-outline-brand btn-sm w-100 fw-semibold py-2">
                                            {{ __('Read Article') }}
                                        </a>
                                    </div>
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
    </div>

    {{-- Native Fetch API Knowledge Live Search Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function debounce(func, wait = 400) {
                let timeout;
                return function (...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

            async function fetchApi(url) {
                const response = await fetch(url, {
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return await response.json();
            }

            const searchInput = document.getElementById('knowledge-search');
            const resultsWrapper = document.getElementById('knowledge-results-wrapper');

            if (searchInput && resultsWrapper) {
                const initialHtml = resultsWrapper.innerHTML;

                const performKnowledgeSearch = debounce(async () => {
                    const query = searchInput.value.trim().toLowerCase();

                    if (!query) {
                        resultsWrapper.innerHTML = initialHtml;
                        return;
                    }

                    resultsWrapper.innerHTML = `
                        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                            <div class="spinner-border text-success mb-3" role="status"></div>
                            <h5 class="fw-bold text-dark mb-0">Searching articles...</h5>
                        </div>
                    `;

                    try {
                        const res = await fetchApi("{{ url('/api/knowledge') }}");
                        const postList = Array.isArray(res) ? res : (res.data || []);

                        const filtered = postList.filter(item => {
                            const title = (item.title || '').toLowerCase();
                            const category = (item.category || '').toLowerCase();
                            const content = (item.content || '').toLowerCase();

                            return title.includes(query) || category.includes(query) || content.includes(query);
                        });

                        if (filtered.length === 0) {
                            resultsWrapper.innerHTML = `
                                <div class="alert alert-warning text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                                    <h5 class="fw-bold mb-2 text-dark">No matching articles found.</h5>
                                    <p class="text-muted mb-0 small">Try adjusting your search query.</p>
                                </div>
                            `;
                            return;
                        }

                        let html = '<div class="row g-4 mb-4">';
                        filtered.forEach(item => {
                            html += `
                                <div class="col-12 col-md-6 col-lg-4">
                                    <article class="card card-hover border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white d-flex flex-column">
                                        <div class="card-body p-4 d-flex flex-column justify-content-between flex-grow-1">
                                            <div>
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <span class="badge badge-green rounded-pill px-3 py-1">${item.category || 'General'}</span>
                                                </div>
                                                <h2 class="h5 fw-bold text-dark mb-2">${item.title}</h2>
                                            </div>
                                            <div class="pt-3 border-top mt-auto">
                                                <a href="/knowledge/${item.id}" class="btn btn-outline-brand btn-sm w-100 fw-semibold py-2">Read Article</a>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            `;
                        });
                        html += '</div>';

                        resultsWrapper.innerHTML = html;
                    } catch (error) {
                        resultsWrapper.innerHTML = `
                            <div class="alert alert-danger text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                                <h5 class="fw-bold mb-2 text-dark">Unable to load articles.</h5>
                                <p class="text-muted mb-0 small">Please try again.</p>
                            </div>
                        `;
                    }
                }, 400);

                searchInput.addEventListener('input', performKnowledgeSearch);
            }
        });
    </script>
</x-app-layout>
