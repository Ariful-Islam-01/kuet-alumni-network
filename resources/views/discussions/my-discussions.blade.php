{{-- My Discussions Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('My Discussions') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Topics you have initiated in the community forum.') }}</p>
            </div>
            <a href="{{ route('discussions.create') }}" class="btn btn-brand d-inline-flex align-items-center gap-2 fw-semibold px-4 py-2" style="border-radius: 10px;">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('New Discussion') }}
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
        @if($discussions->isEmpty())
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                    </svg>
                </div>
                <h2 class="h5 fw-bold mb-2 text-dark">{{ __('You have not started any discussions yet.') }}</h2>
                <p class="text-muted mb-0 small">{{ __('Click the "New Discussion" button above to initiate a topic and connect with other members.') }}</p>
            </div>
        @else
            {{-- Discussions Table --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase">{{ __('Discussion Title') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Category') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase text-center">{{ __('Status') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Created Date') }}</th>
                                <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($discussions as $discussion)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-dark">{{ $discussion->title }}</div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge badge-green px-2.5 py-1.5 rounded-3">{{ $discussion->category }}</span>
                                    </td>
                                    <td class="py-3 text-center">
                                        @if($discussion->status === 'Open')
                                            <span class="badge badge-blue px-3 py-1.5 rounded-pill">{{ __('Open') }}</span>
                                        @else
                                            <span class="badge badge-gray px-3 py-1.5 rounded-pill">{{ __('Closed') }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div class="text-secondary small">{{ $discussion->created_at->format('M d, Y') }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('discussions.show', $discussion) }}" class="btn btn-sm btn-light border text-dark fw-semibold" title="{{ __('View discussion') }}">
                                                {{ __('View') }}
                                            </a>
                                            <a href="{{ route('discussions.edit', $discussion) }}" class="btn btn-sm btn-outline-brand fw-semibold" title="{{ __('Edit topic') }}">
                                                {{ __('Edit') }}
                                            </a>
                                            <form action="{{ route('discussions.destroy', $discussion) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this discussion?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" title="{{ __('Delete topic') }}">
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
            @if ($discussions->hasPages())
                <nav class="d-flex justify-content-center" aria-label="{{ __('My discussions pagination') }}">
                    {{ $discussions->links() }}
                </nav>
            @endif
        @endif
    </div>
</x-app-layout>
