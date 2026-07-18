{{-- Admin Replies Moderation Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Manage Replies') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Administrative moderation panel for forum replies.') }}</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Back to Admin Dashboard') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        {{-- Success Banner Alert --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Empty state check --}}
        @if($replies->isEmpty())
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No replies are currently in the system.') }}</h2>
            </div>
        @else
            {{-- Admin Replies Table --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase">{{ __('Discussion') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Reply Author') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Reply Preview') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Created Date') }}</th>
                                <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($replies as $reply)
                                <tr>
                                    <td class="px-4 py-3">
                                        @if($reply->discussion)
                                            <div class="fw-bold text-dark">
                                                <a href="{{ route('discussions.show', $reply->discussion) }}" class="text-decoration-none text-dark hover-brand">
                                                    {{ $reply->discussion->title }}
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-muted small italic">{{ __('Deleted Discussion') }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div class="small fw-semibold text-dark">{{ $reply->user?->name ?: __('KUET Member') }}</div>
                                        <div class="text-secondary small">{{ $reply->user?->email }}</div>
                                    </td>
                                    <td class="py-3" style="max-width: 350px;">
                                        <div class="text-secondary small text-truncate">
                                            {{ Str::limit($reply->content, 80) }}
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="text-secondary small">{{ $reply->created_at->format('M d, Y H:i') }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <form action="{{ route('admin.replies.destroy', $reply) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this reply?') }}');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination Links --}}
            @if ($replies->hasPages())
                <nav class="d-flex justify-content-center" aria-label="{{ __('Admin replies pagination') }}">
                    {{ $replies->links() }}
                </nav>
            @endif
        @endif
    </div>
</x-app-layout>
