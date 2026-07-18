{{-- Forgot Password View --}}
<x-guest-layout>
    <div class="text-center mb-3">
        <h3 class="text-white fw-bold mb-1">{{ __('Reset Password') }}</h3>
        <p class="text-secondary small">
            {{ __('Forgot your password? Enter your registered email address and we will send you a password reset link.') }}
        </p>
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
                   placeholder="name@kuet.ac.bd"
                   required 
                   autofocus>
            @error('email')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Action Buttons --}}
        <button type="submit" class="btn btn-custom w-100 py-2.5 mb-3">
            {{ __('Send Reset Link') }}
        </button>

        <div class="text-center pt-2 border-top border-secondary border-opacity-20">
            <a class="small link-custom fw-semibold" href="{{ route('login') }}">
                &larr; {{ __('Back to Sign In') }}
            </a>
        </div>
    </form>
</x-guest-layout>
