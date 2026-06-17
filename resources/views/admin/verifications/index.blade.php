{{-- Alumni Verification List Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Pending Alumni Verifications') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">

                {{-- Status Alert Notifications --}}
                @if (session('message'))
                    <div class="alert alert-{{ session('status') === 'danger' ? 'danger' : 'success' }} alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
                        <div class="d-flex align-items-center">
                            @if (session('status') === 'danger')
                                <svg class="me-2" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                <svg class="me-2" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            @endif
                            <strong>{{ session('status') === 'danger' ? __('Rejected!') : __('Success!') }}</strong> &nbsp; {{ session('message') }}
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Verification List Card --}}
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-dark py-3 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="text-white mb-0 fw-semibold">{{ __('Awaiting Verification') }}</h5>
                        <span class="badge bg-secondary rounded-pill px-3 py-2 fw-medium" style="font-size: 0.8rem;">
                            {{ $alumni->total() }} {{ __('pending requests') }}
                        </span>
                    </div>

                    <div class="card-body p-0">
                        @if ($alumni->isEmpty())
                            <div class="text-center py-5">
                                <svg class="text-muted mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <h5 class="text-secondary fw-semibold">{{ __('No Pending Verifications') }}</h5>
                                <p class="text-muted mb-0 small">{{ __('All alumni profiles are currently up-to-date.') }}</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="py-3 ps-4" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #475569;">{{ __('Alumni Name') }}</th>
                                            <th class="py-3" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #475569;">{{ __('Email Address') }}</th>
                                            <th class="py-3" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #475569;">{{ __('Department') }}</th>
                                            <th class="py-3" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #475569;">{{ __('Batch') }}</th>
                                            <th class="py-3 text-end pe-4" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #475569;">{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($alumni as $user)
                                            <tr>
                                                <td class="ps-4 py-3">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ $user->profile?->profile_photo_url ?? asset('images/default-avatar.png') }}" alt="{{ $user->name }}" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #e2e8f0;">
                                                        <div>
                                                            <div class="fw-bold text-dark">{{ $user->name }}</div>
                                                            <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.7rem; font-weight: 600;">{{ __('Pending') }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-3 text-secondary" style="font-size: 0.95rem;">{{ $user->email }}</td>
                                                <td class="py-3 text-dark" style="font-size: 0.95rem;">{{ $user->profile?->department ?: __('N/A') }}</td>
                                                <td class="py-3 text-dark" style="font-size: 0.95rem;">{{ $user->profile?->batch ?: __('N/A') }}</td>
                                                <td class="py-3 text-end pe-4">
                                                    <a href="{{ route('admin.verifications.show', $user) }}" class="btn btn-outline-primary btn-sm px-3 py-1 fw-bold" style="border-radius: 8px;">
                                                        {{ __('View Profile') }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    {{-- Clean Pagination Footer --}}
                    @if ($alumni->hasPages())
                        <div class="card-footer bg-white py-3 px-4 border-top border-light">
                            <div class="d-flex justify-content-center">
                                {{ $alumni->links() }}
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
