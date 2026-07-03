{{-- Admin Replies Moderation Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Manage Replies') }}
        </h1>
    </x-slot>

    <div class="container py-5">
        {{-- Success Banner Alert --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Empty state check --}}
        @if($replies->isEmpty())
            <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No replies are currently in the system.') }}</h2>
            </div>
        @else
            {{-- Admin Replies Table --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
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
                                                <a href="{{ route('discussions.show', $reply->discussion) }}" class="text-decoration-none text-dark hover-primary">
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
                                        {{-- Delete Reply --}}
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
