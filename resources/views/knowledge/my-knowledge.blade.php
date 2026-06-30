{{-- My Knowledge Posts Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fs-4 fw-bold text-dark mb-0">
                {{ __('My Knowledge Posts') }}
            </h1>
            <a href="{{ route('knowledge.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 fw-semibold px-4 py-2" style="border-radius: 10px;">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('Publish Post') }}
            </a>
        </div>
    </x-slot>

    {{-- Styling --}}
    <style>
        .post-thumbnail-preview {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>

    <div class="container py-5">
        {{-- Success Banner Alert --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Empty state check --}}
        @if($posts->isEmpty())
            <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h2 class="h5 fw-bold mb-2 text-dark">{{ __('You have not published any posts yet.') }}</h2>
                <p class="text-muted mb-0 small">{{ __('Click the "Publish Post" button above to share your first article with the KUET community.') }}</p>
            </div>
        @else
            {{-- Knowledge Posts Table --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase" style="width: 100px;">{{ __('Thumbnail') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Post Title') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Category') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase text-center">{{ __('Status') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Created Date') }}</th>
                                <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($posts as $post)
                                <tr>
                                    <td class="px-4 py-3">
                                        @if($post->thumbnail)
                                            <img src="{{ Storage::disk('public')->url($post->thumbnail) }}" alt="{{ $post->title }}" class="post-thumbnail-preview">
                                        @else
                                            <div class="post-thumbnail-preview">
                                                {{ __('POST') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div class="fw-bold text-dark">{{ $post->title }}</div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded-3">{{ $post->category }}</span>
                                    </td>
                                    <td class="py-3 text-center">
                                        @if($post->status === 'Published')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill">{{ __('Published') }}</span>
                                        @elseif($post->status === 'Draft')
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1.5 rounded-pill">{{ __('Draft') }}</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1.5 rounded-pill">{{ __('Archived') }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div class="text-secondary small">{{ $post->created_at->format('M d, Y') }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('knowledge.edit', $post) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit post') }}">
                                                {{ __('Edit') }}
                                            </a>
                                            <form action="{{ route('knowledge.destroy', $post) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this post?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('Delete post') }}">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination Links --}}
            @if ($posts->hasPages())
                <nav class="d-flex justify-content-center" aria-label="{{ __('My knowledge posts pagination') }}">
                    {{ $posts->links() }}
                </nav>
            @endif
        @endif
    </div>
</x-app-layout>
