{{-- Forgot Password View --}}
<x-guest-layout>
    <h3 class="text-center mb-3 text-white fw-bold">{{ __('Reset Password') }}</h3>

    <div class="mb-4 text-secondary small text-center">
        {{ __('Forgot your password? No problem. Just enter your registered email address and we will send you a link to reset it.') }}
    </div>

    {{-- Session Status block --}}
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

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        {{-- Email Address input group --}}
        <div class="mb-4">
            <label for="email" class="form-label-custom">{{ __('Email Address') }}</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   class="form-control form-control-custom @error('email') is-invalid @enderror" 
                   required 
                   autofocus>
            @error('email')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Action Buttons & Links --}}
        <div class="d-flex align-items-center justify-content-between">
            <a class="small link-custom" href="{{ route('login') }}">
                {{ __('Back to login') }}
            </a>

            <button type="submit" class="btn btn-custom">
                {{ __('Send Reset Link') }}
            </button>
        </div>
    </form>
</x-guest-layout>
