{{-- Pending Verification Guest View --}}
<x-guest-layout>
    <div class="text-center mb-4">
        <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: rgba(245, 158, 11, 0.15); color: #f59e0b; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
            <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h3 class="text-white fw-bold mb-1">{{ __('Verification Pending') }}</h3>
        <p class="text-secondary small mb-0">{{ __('Administrator review required') }}</p>
    </div>

    {{-- Bootstrap alert notifying user about verification status --}}
    <div class="alert alert-warning border-warning border-opacity-20 bg-warning bg-opacity-10 text-warning p-4 mb-4" role="alert">
        <h4 class="alert-heading fw-bold fs-6 mb-2">{{ __('Verification Required') }}</h4>
        <p class="mb-0 small" style="line-height: 1.6;">
            {{ __('Your alumni account registration was received successfully. However, a site administrator must verify your alumni status before you can access the dashboard. Please check back later.') }}
        </p>
    </div>

    {{-- Logout action to allow user to sign out and log back in or use another account --}}
    <form method="POST" action="{{ route('logout') }}" class="text-center">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100 py-2.5" style="border-radius: 10px;">
            {{ __('Log Out') }}
        </button>
    </form>
</x-guest-layout>
