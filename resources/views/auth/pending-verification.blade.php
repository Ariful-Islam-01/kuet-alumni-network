{{-- Pending Verification Guest View --}}
<x-guest-layout>
    <div class="text-center mb-4">
        <h3 class="text-white fw-bold">{{ __('Verification Pending') }}</h3>
    </div>

    {{-- Bootstrap alert notifying user about verification status --}}
    <div class="alert alert-warning border-warning border-opacity-20 bg-warning bg-opacity-10 text-warning p-4 mb-4" role="alert">
        <h4 class="alert-heading fw-bold mb-2">{{ __('Verification Required') }}</h4>
        <p class="mb-0 small">
            {{ __('Your alumni account registration was received successfully. However, a site administrator must verify your alumni status before you can access the dashboard. Please check back later.') }}
        </p>
    </div>

    {{-- Logout action to allow user to sign out and log back in or use another account --}}
    <form method="POST" action="{{ route('logout') }}" class="text-center">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100" style="border-radius: 10px; padding: 12px 24px;">
            {{ __('Log Out') }}
        </button>
    </form>
</x-guest-layout>
