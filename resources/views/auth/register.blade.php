{{-- Register View --}}
<x-guest-layout>
    <h3 class="text-center mb-4 text-white fw-bold">{{ __('Create Account') }}</h3>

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

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Name input group --}}
        <div class="mb-3">
            <label for="name" class="form-label-custom">{{ __('Name') }}</label>
            <input id="name" 
                   type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   class="form-control form-control-custom @error('name') is-invalid @enderror" 
                   required 
                   autofocus 
                   autocomplete="name">
            @error('name')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email Address input group --}}
        <div class="mb-3">
            <label for="email" class="form-label-custom">{{ __('Email') }}</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   class="form-control form-control-custom @error('email') is-invalid @enderror" 
                   required 
                   autocomplete="username">
            @error('email')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password input group --}}
        <div class="mb-3">
            <label for="password" class="form-label-custom">{{ __('Password') }}</label>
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
            <label for="password_confirmation" class="form-label-custom">{{ __('Confirm Password') }}</label>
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

        {{-- Action Buttons & Links --}}
        <div class="d-flex align-items-center justify-content-between">
            <a class="small link-custom" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <button type="submit" class="btn btn-custom">
                {{ __('Register') }}
            </button>
        </div>
    </form>
</x-guest-layout>
