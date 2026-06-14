{{-- Reset Password View --}}
<x-guest-layout>
    <h3 class="text-center mb-4 text-white fw-bold">{{ __('New Password') }}</h3>

    {{-- Validation Errors alert block --}}
    @if ($errors->any())
        <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-20 text-danger-custom mb-4 small" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        {{-- Password Reset Token --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- Email Address input group --}}
        <div class="mb-3">
            <label for="email" class="form-label-custom">{{ __('Email Address') }}</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email', $request->email) }}" 
                   class="form-control form-control-custom @error('email') is-invalid @enderror" 
                   required 
                   autofocus 
                   autocomplete="username">
            @error('email')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password input group --}}
        <div class="mb-3">
            <label for="password" class="form-label-custom">{{ __('New Password') }}</label>
            <input id="password" 
                   type="password" 
                   name="password" 
                   class="form-control form-control-custom @error('password') is-invalid @enderror" 
                   required 
                   autocomplete="new-password">
            @error('password')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Confirm Password input group --}}
        <div class="mb-4">
            <label for="password_confirmation" class="form-label-custom">{{ __('Confirm New Password') }}</label>
            <input id="password_confirmation" 
                   type="password" 
                   name="password_confirmation" 
                   class="form-control form-control-custom @error('password_confirmation') is-invalid @enderror" 
                   required 
                   autocomplete="new-password">
            @error('password_confirmation')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Submit Action --}}
        <div class="text-end">
            <button type="submit" class="btn btn-custom w-100">
                {{ __('Reset Password') }}
            </button>
        </div>
    </form>
</x-guest-layout>
