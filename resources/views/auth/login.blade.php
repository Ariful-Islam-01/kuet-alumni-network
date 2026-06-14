{{-- Login View --}}
<x-guest-layout>
    <h3 class="text-center mb-4 text-white fw-bold">{{ __('Sign In') }}</h3>

    {{-- Session Status message block --}}
    @if (session('status'))
        <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-20 mb-4 small" role="alert">
            {{ session('status') }}
        </div>
    @endif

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

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email Address input group --}}
        <div class="mb-3">
            <label for="email" class="form-label-custom">{{ __('Email') }}</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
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
            <label for="password" class="form-label-custom">{{ __('Password') }}</label>
            <input id="password" 
                   type="password" 
                   name="password" 
                   class="form-control form-control-custom @error('password') is-invalid @enderror" 
                   required 
                   autocomplete="current-password">
            @error('password')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Remember Me checkbox --}}
        <div class="form-check mb-4">
            <input id="remember_me" 
                   type="checkbox" 
                   name="remember" 
                   class="form-check-input" 
                   style="background-color: rgba(15, 23, 42, 0.6); border-color: rgba(255, 255, 255, 0.15);">
            <label class="form-check-label text-secondary small" for="remember_me">
                {{ __('Remember me') }}
            </label>
        </div>

        {{-- Action Buttons & Links --}}
        <div class="d-flex align-items-center justify-content-between">
            @if (Route::has('password.request'))
                <a class="small link-custom" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button type="submit" class="btn btn-custom">
                {{ __('Log in') }}
            </button>
        </div>
    </form>
</x-guest-layout>
