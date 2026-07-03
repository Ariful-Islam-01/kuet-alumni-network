{{-- Admin Discussions Management Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Manage Discussions') }}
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
        @if($discussions->isEmpty())
            <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No community discussions are currently in the system.') }}</h2>
            </div>
        @else
            {{-- Admin Discussions Table --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase">{{ __('Discussion Title') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Category') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Author') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase text-center">{{ __('Replies') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase text-center">{{ __('Status') }}</th>
                                <th class="py-3 text-secondary small fw-semibold text-uppercase">{{ __('Created Date') }}</th>
                                <th class="px-4 py-3 text-secondary small fw-semibold text-uppercase text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($discussions as $disc)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-dark">
                                            <a href="{{ route('discussions.show', $disc) }}" class="text-decoration-none text-dark hover-primary">
                                                {{ $disc->title }}
                                            </a>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded-3">{{ $disc->category }}</span>
                                    </td>
                                    <td class="py-3">
                                        <div class="small fw-semibold text-dark">{{ $disc->user?->name ?: __('KUET Member') }}</div>
                                        <div class="text-secondary small">{{ $disc->user?->email }}</div>
                                    </td>
                                    <td class="py-3 text-center fw-bold text-secondary">
                                        {{ $disc->replies_count }}
                                    </td>
                                    <td class="py-3 text-center">
                                        @if($disc->status === 'Open')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill">{{ __('Open') }}</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1.5 rounded-pill">{{ __('Closed') }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div class="text-secondary small">{{ $disc->created_at->format('M d, Y') }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-inline-flex gap-2 align-items-center">
                                            {{-- Toggle Status form --}}
                                            <form action="{{ route('admin.discussions.status', $disc) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $disc->status === 'Open' ? 'Closed' : 'Open' }}">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary fw-semibold">
                                                    {{ $disc->status === 'Open' ? __('Close') : __('Open') }}
                                                </button>
                                            </form>

                                            {{-- Edit --}}
                                            <a href="{{ route('admin.discussions.edit', $disc) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                                {{ __('Edit') }}
                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ route('discussions.destroy', $disc) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this discussion?') }}');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">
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
                <nav class="d-flex justify-content-center" aria-label="{{ __('Admin discussions pagination') }}">
                    {{ $discussions->links() }}
                </nav>
            @endif
        @endif
    </div>
</x-app-layout>
