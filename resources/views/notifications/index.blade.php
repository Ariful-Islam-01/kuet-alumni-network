{{-- Notification List View (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Notifications') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="row">
            <div class="col-12 col-lg-8 mx-auto">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-dark mb-0">{{ __('Your Notifications') }}</h4>
                    
                    @if($notifications->where('is_read', false)->isNotEmpty())
                        <form action="{{ route('notifications.read-all') }}" method="POST" id="mark-all-read-form">
                            @csrf
                            <button type="submit" id="mark-all-read-btn" class="btn btn-outline-primary btn-sm fw-semibold rounded-3 px-3">
                                {{ __('Mark All as Read') }}
                            </button>
                        </form>
                    @endif
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($notifications->isEmpty())
                    <div class="card border shadow-sm rounded-4 p-5 bg-white text-center">
                        <div class="py-5">
                            <svg class="text-muted mb-3" width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <h5 class="fw-bold text-dark">{{ __('No notifications available.') }}</h5>
                            <p class="text-muted small mb-0">{{ __('You will receive alerts here when events or activities happen.') }}</p>
                        </div>
                    </div>
                @else
                    <div class="card border shadow-sm rounded-4 overflow-hidden bg-white">
                        <div class="list-group list-group-flush" id="notification-list-container">
                            @foreach($notifications as $notif)
                                <div class="list-group-item p-4 border-0 border-bottom d-flex align-items-start gap-3 notification-item {{ $notif->is_read ? 'bg-light bg-opacity-25' : 'bg-white' }}" style="{{ $notif->is_read ? '' : 'border-left: 4px solid #3b82f6 !important;' }}">
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h6 class="fw-bold mb-0 text-dark d-flex align-items-center {{ $notif->is_read ? 'text-opacity-75' : '' }}">
                                                @php
                                                    $badgeClass = match($notif->type) {
                                                        'success' => 'bg-success text-white',
                                                        'danger' => 'bg-danger text-white',
                                                        'warning' => 'bg-warning text-dark',
                                                        default => 'bg-primary text-white',
                                                    };
                                                @endphp
                                                <span class="badge {{ $badgeClass }} text-capitalize me-2" style="font-size: 0.7rem; padding: 0.25em 0.5em;">
                                                    {{ $notif->type }}
                                                </span>
                                                {{ $notif->title }}
                                                <span class="status-badge badge {{ $notif->is_read ? 'bg-secondary bg-opacity-25 text-secondary border' : 'bg-primary bg-opacity-10 text-primary border border-primary-subtle' }} ms-2" style="font-size: 0.65rem; padding: 0.25em 0.5em;">
                                                    {{ $notif->is_read ? __('Read') : __('Unread') }}
                                                </span>
                                            </h6>
                                            <span class="text-muted small">{{ $notif->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-secondary small mb-2 {{ $notif->is_read ? 'text-opacity-75' : '' }}">
                                            {{ $notif->message }}
                                        </p>
                                        
                                        @if($notif->reference_type && $notif->reference_id)
                                            <div class="mb-2">
                                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1 small rounded-pill" style="font-size: 0.7rem;">
                                                    {{ class_basename($notif->reference_type) }} #{{ $notif->reference_id }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    @if(!$notif->is_read)
                                        <form action="{{ route('notifications.read', $notif) }}" method="POST" class="mark-single-read-form ms-auto">
                                            @csrf
                                            <button type="submit" class="btn btn-light btn-sm text-primary fw-semibold rounded-3 px-2 border" title="{{ __('Mark as read') }}">
                                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Native Fetch API Notification Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Helper to update navbar badge count dynamically
            function updateNavbarBadge(count) {
                const badge = document.getElementById('unread-notifications-badge');
                if (badge) {
                    if (count > 0) {
                        badge.textContent = count;
                        badge.classList.remove('d-none');
                    } else {
                        badge.textContent = '0';
                        badge.classList.add('d-none');
                    }
                }
            }

            // Mark single notification as read via Fetch API
            document.querySelectorAll('.mark-single-read-form').forEach(form => {
                form.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    const btn = this.querySelector('button[type="submit"]');
                    const itemRow = this.closest('.notification-item');
                    btn.disabled = true;

                    try {
                        const response = await fetch(this.action, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.querySelector('input[name="_token"]').value,
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        const res = await response.json();
                        if (response.ok && res.success) {
                            // DOM update: styling and status badge
                            if (itemRow) {
                                itemRow.style.borderLeft = 'none';
                                itemRow.classList.add('bg-light', 'bg-opacity-25');
                                itemRow.classList.remove('bg-white');
                                const statusBadge = itemRow.querySelector('.status-badge');
                                if (statusBadge) {
                                    statusBadge.textContent = 'Read';
                                    statusBadge.className = 'status-badge badge bg-secondary bg-opacity-25 text-secondary border ms-2';
                                }
                            }
                            this.remove();

                            // Live Notification Badge update
                            if (res.unread_count !== undefined) {
                                updateNavbarBadge(res.unread_count);
                            }
                        }
                    } catch (err) {
                        btn.disabled = false;
                    }
                });
            });

            // Mark ALL notifications as read via Fetch API
            const markAllForm = document.getElementById('mark-all-read-form');
            if (markAllForm) {
                markAllForm.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    const btn = document.getElementById('mark-all-read-btn');
                    btn.disabled = true;
                    btn.textContent = 'Processing...';

                    try {
                        const response = await fetch(this.action, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.querySelector('input[name="_token"]').value,
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        const res = await response.json();
                        if (response.ok && res.success) {
                            // DOM update: update all notification rows to read
                            document.querySelectorAll('.notification-item').forEach(itemRow => {
                                itemRow.style.borderLeft = 'none';
                                itemRow.classList.add('bg-light', 'bg-opacity-25');
                                itemRow.classList.remove('bg-white');
                                const statusBadge = itemRow.querySelector('.status-badge');
                                if (statusBadge) {
                                    statusBadge.textContent = 'Read';
                                    statusBadge.className = 'status-badge badge bg-secondary bg-opacity-25 text-secondary border ms-2';
                                }
                            });

                            document.querySelectorAll('.mark-single-read-form').forEach(f => f.remove());
                            markAllForm.remove();
                            updateNavbarBadge(0);
                        } else {
                            btn.disabled = false;
                            btn.textContent = 'Mark All as Read';
                        }
                    } catch (err) {
                        btn.disabled = false;
                        btn.textContent = 'Mark All as Read';
                    }
                });
            }
        });
    </script>
</x-app-layout>
