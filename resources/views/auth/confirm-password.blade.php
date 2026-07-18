{{-- Confirm Password View --}}
<x-guest-layout>
    <div class="text-center mb-4">
        <h3 class="text-white fw-bold mb-1">{{ __('Confirm Password') }}</h3>
        <p class="text-secondary small">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        {{-- Password --}}
        <div class="mb-4">
            <label for="password" class="form-label-custom">{{ __('Password') }}</label>
            <input id="password" 
                   type="password" 
                   name="password" 
                   class="form-control form-control-custom @error('password') is-invalid @enderror" 
                   placeholder="••••••••"
                   required 
                   autocomplete="current-password">
            @error('password')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-custom w-100 py-2.5">
            {{ __('Confirm Password') }}
        </button>
    </form>
</x-guest-layout>
